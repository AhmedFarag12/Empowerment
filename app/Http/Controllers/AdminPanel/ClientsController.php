<?php

namespace App\Http\Controllers\AdminPanel;

use App\Models\Client;
use Illuminate\Http\Request;
use GuzzleHttp\Promise\Create;
use App\Http\Controllers\Controller;
use App\Http\Requests\AdminPanel\UpdateCityRequest;
use App\Http\Requests\AdminPanel\CreateClientRequest;
use App\Http\Requests\AdminPanel\UpdateClientRequest;

class ClientsController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $clients = Client::all();
        return view('AdminPanel.clients.index', get_defined_vars());
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {

        return view('AdminPanel.clients.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(CreateClientRequest $request)
    {

        $data = $request->validated();
        $client = Client::create($data);
        return redirect()->route('clients.index')->with('success', __('lang.created'));
    }
    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Client $client)
    {

        return view('AdminPanel.clients.edit', get_defined_vars());
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateClientRequest $request, Client $client)
    {
        $data = $request->validated();
        $client->update($data);
        return redirect()->route('clients.index')->with('success', __('lang.updated'));
    }

    public function destroy(Client $client)
    {
        $client->update([
            'status' => $client->status=='0'?'1':'0',
        ]);
        return redirect()->route('clients.index')->with('success', __('lang.deleted'));
    }
}
