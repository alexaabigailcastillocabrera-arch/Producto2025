<?php

namespace App\Http\Controllers;

use App\Models\Unidadmedida;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use App\Http\Requests\UnidadmedidaRequest;
use Illuminate\Support\Facades\Redirect;
use Illuminate\View\View;

class UnidadmedidaController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request): View
    {
        $unidadmedidas = Unidadmedida::paginate();

        return view('unidadmedida.index', compact('unidadmedidas'))
            ->with('i', ($request->input('page', 1) - 1) * $unidadmedidas->perPage());
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create(): View
    {
        $unidadmedida = new Unidadmedida();

        return view('unidadmedida.create', compact('unidadmedida'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(UnidadmedidaRequest $request): RedirectResponse
    {
        Unidadmedida::create($request->validated());

        return Redirect::route('unidadmedidas.index')
            ->with('success', 'Unidadmedida created successfully.');
    }

    /**
     * Display the specified resource.
     */
    public function show($id): View
    {
        $unidadmedida = Unidadmedida::find($id);

        return view('unidadmedida.show', compact('unidadmedida'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit($id): View
    {
        $unidadmedida = Unidadmedida::find($id);

        return view('unidadmedida.edit', compact('unidadmedida'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UnidadmedidaRequest $request, Unidadmedida $unidadmedida): RedirectResponse
    {
        $unidadmedida->update($request->validated());

        return Redirect::route('unidadmedidas.index')
            ->with('success', 'Unidadmedida updated successfully');
    }

    public function destroy($id): RedirectResponse
    {
        Unidadmedida::find($id)->delete();

        return Redirect::route('unidadmedidas.index')
            ->with('success', 'Unidadmedida deleted successfully');
    }
}
