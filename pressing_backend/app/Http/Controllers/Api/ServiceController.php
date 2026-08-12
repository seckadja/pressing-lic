<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\ServiceRequest;
use App\Http\services\ServiceCatalogueService;
use App\Models\Service;
use Illuminate\Http\Request;

class ServiceController extends Controller
{
    protected $service;

    public function __construct(ServiceCatalogueService $service)
    {
        $this->service = $service;
    }

    public function index(Request $request)
    {
        $libelle = $request->query('libelle');

        if ($request->user() && $request->user()->estGestionnaire()) {
            return response()->json($this->service->listerTout($libelle));
        }

        return response()->json($this->service->listerCatalogue($libelle));
    }

    public function store(ServiceRequest $request)
    {
        $service = $this->service->store($request->validated());
        return response()->json($service, 201);
    }

    public function show(Service $service)
    {
        return response()->json($service);
    }

    public function update(ServiceRequest $request, Service $service)
    {
        $service = $this->service->update($service, $request->validated());
        return response()->json($service);
    }

    public function archiver(Service $service)
    {
        $service = $this->service->archiver($service);
        return response()->json($service);
    }

    public function destroy(Service $service)
    {
        $this->service->delete($service);
        return response()->json(null, 204);
    }
}
