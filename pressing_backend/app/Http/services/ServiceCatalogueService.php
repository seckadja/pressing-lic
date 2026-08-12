<?php

namespace App\Http\services;

use App\Models\Service;

class ServiceCatalogueService
{
    public function listerCatalogue(?string $libelle = null)
    {
        return Service::actif()->filtreLibelle($libelle)->get();
    }

    public function listerTout(?string $libelle = null)
    {
        return Service::filtreLibelle($libelle)->get();
    }

    public function store(array $data): Service
    {
        return Service::create($data);
    }

    public function update(Service $service, array $data): Service
    {
        $service->update($data);
        return $service;
    }

    public function archiver(Service $service): Service
    {
        $service->update(['actif' => false]);
        return $service;
    }

    public function delete(Service $service): void
    {
        $service->delete();
    }
}
