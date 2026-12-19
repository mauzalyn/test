<?php
namespace App\Http\Controllers;

use Illuminate\Http\Request;

abstract class CrudController extends Controller
{
    protected string $model;
    protected string $title;
    protected string $route;
    protected string $view = 'crud';

    // [nama_field => [label, tipe input, aturan validasi, pilihan]]
    abstract protected function fields(?int $id = null): array;

    public function index(Request $request)
    {
        return view($this->view, [
            'title' => $this->title,
            'route' => $this->route,
            'model' => $this->model,
            'fields' => $this->fields(),
            'items' => $this->model::latest()
                ->when($this->route === 'wilayah' && $request->filled('q'), fn ($query) => $query->where('kecamatan', 'like', '%'.$request->q.'%'))
                ->paginate(10)->withQueryString(),
            'edit' => $request->filled('edit') ? $this->model::findOrFail($request->edit) : null,
        ]);
    }

    public function store(Request $request)
    {
        $this->model::create($this->input($request));
        return to_route("{$this->route}.index")->with('ok', 'Data disimpan.');
    }

    public function update(Request $request, int $id)
    {
        $data = $this->input($request, $id);
        if (empty($data['password'])) unset($data['password']);
        $this->model::findOrFail($id)->update($data);
        return to_route("{$this->route}.index")->with('ok', 'Data diperbarui.');
    }

    public function destroy(int $id)
    {
        $this->model::findOrFail($id)->delete();
        return back()->with('ok', 'Data dihapus.');
    }

    private function input(Request $request, ?int $id = null): array
    {
        return $request->validate(array_map(fn ($f) => $f[2], $this->fields($id)));
    }
}