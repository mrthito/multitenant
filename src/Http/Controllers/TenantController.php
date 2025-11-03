<?php

namespace MrThito\MultiTenant\Http\Controllers;

use Illuminate\Http\JsonResponse;
use Illuminate\Routing\Controller;
use MrThito\MultiTenant\Http\Requests\TenantRequest;
use MrThito\MultiTenant\Services\TenantService;

class TenantController extends Controller
{
    public function __construct(
        protected TenantService $tenantService
    ) {}

    public function index(): JsonResponse
    {
        // Blueprint: List all tenants
    }

    public function store(TenantRequest $request): JsonResponse
    {
        // Blueprint: Create a new tenant
    }

    public function show(int $id): JsonResponse
    {
        // Blueprint: Show tenant details
    }

    public function update(TenantRequest $request, int $id): JsonResponse
    {
        // Blueprint: Update tenant
    }

    public function destroy(int $id): JsonResponse
    {
        // Blueprint: Delete tenant
    }
}
