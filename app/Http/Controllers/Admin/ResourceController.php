<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

/**
 * CRUD generik untuk semua modul admin, digerakkan oleh config/gayorasa.php.
 */
class ResourceController extends Controller
{
    protected function cfg(string $resource): array
    {
        $all = config('gayorasa.resources');
        abort_unless(isset($all[$resource]), 404);

        return $all[$resource] + ['key' => $resource];
    }

    protected function rules(array $c): array
    {
        return collect($c['fields'])->mapWithKeys(fn ($f) => [$f['name'] => $f['rules']])->all();
    }

    protected function labels(array $c): array
    {
        return collect($c['fields'])->mapWithKeys(fn ($f) => [$f['name'] => $f['label']])->all();
    }

    protected function messages(): array
    {
        return [
            'required' => ':attribute wajib diisi.',
            'max' => ['string' => ':attribute maksimal :max karakter.', 'file' => 'Ukuran :attribute maksimal :max KB.'],
            'image' => ':attribute harus berupa gambar.',
            'mimes' => 'Format :attribute harus jpg, jpeg, png, atau webp.',
            'exists' => ':attribute tidak valid.',
            'in' => ':attribute tidak valid.',
            'date' => ':attribute bukan tanggal yang valid.',
            'after_or_equal' => ':attribute tidak boleh sebelum tanggal mulai.',
        ];
    }

    protected function formData(array $c): array
    {
        $categories = ! empty($c['category'])
            ? Category::where('type', $c['category'])->orderBy('name')->get()
            : collect();

        return compact('c', 'categories');
    }

    protected function slug(string $model, string $text, ?int $ignoreId = null): string
    {
        $base = Str::slug($text) ?: 'item';
        $slug = $base;
        $i = 2;
        while ($model::where('slug', $slug)->when($ignoreId, fn ($q) => $q->where('id', '!=', $ignoreId))->exists()) {
            $slug = $base.'-'.$i++;
        }

        return $slug;
    }

    protected function payload(Request $request, array $c, $existing = null): array
    {
        $data = $request->validate($this->rules($c), $this->messages(), $this->labels($c));

        foreach ($c['fields'] as $f) {
            $name = $f['name'];
            if ($f['type'] === 'checkbox') {
                $data[$name] = $request->boolean($name);
            }
            if ($f['type'] === 'image') {
                unset($data[$name]);
                if ($request->hasFile($name)) {
                    if ($existing?->{$name}) {
                        Storage::disk('public')->delete($existing->{$name});
                    }
                    $data[$name] = $request->file($name)->store('uploads/'.$c['key'], 'public');
                }
            }
        }

        $title = $data[$c['title']];
        if (! $existing || $existing->{$c['title']} !== $title) {
            $data['slug'] = $this->slug($c['model'], $title, $existing?->id);
        }

        return $data;
    }

    public function index(Request $request, string $resource)
    {
        $c = $this->cfg($resource);
        $items = $c['model']::query()
            ->with($c['with'] ?? [])
            ->when($request->query('q'), fn ($q, $t) => $q->where($c['title'], 'like', "%{$t}%"))
            ->latest()->paginate(10)->withQueryString();

        return view('admin.resource.index', compact('c', 'items'));
    }

    public function create(string $resource)
    {
        $c = $this->cfg($resource);

        return view('admin.resource.form', $this->formData($c) + ['item' => null]);
    }

    public function store(Request $request, string $resource)
    {
        $c = $this->cfg($resource);
        $data = $this->payload($request, $c);

        if (! empty($c['set_user'])) {
            $data['user_id'] = Auth::id();
        }

        $c['model']::create($data);

        return redirect()->route('admin.resource.index', $resource)->with('success', 'Data berhasil ditambahkan.');
    }

    public function edit(string $resource, int $id)
    {
        $c = $this->cfg($resource);

        return view('admin.resource.form', $this->formData($c) + ['item' => $c['model']::findOrFail($id)]);
    }

    public function update(Request $request, string $resource, int $id)
    {
        $c = $this->cfg($resource);
        $item = $c['model']::findOrFail($id);
        $item->update($this->payload($request, $c, $item));

        return redirect()->route('admin.resource.index', $resource)->with('success', 'Data berhasil diperbarui.');
    }

    public function destroy(string $resource, int $id)
    {
        $c = $this->cfg($resource);
        $item = $c['model']::findOrFail($id);

        if (! empty($item->image)) {
            Storage::disk('public')->delete($item->image);
        }
        $item->delete();

        return redirect()->route('admin.resource.index', $resource)->with('success', 'Data berhasil dihapus.');
    }
}
