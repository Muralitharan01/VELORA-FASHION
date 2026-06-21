<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Contracts\Repositories\CustomerRepositoryInterface;
use App\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class CustomerController extends Controller
{
    public function __construct(private CustomerRepositoryInterface $customerRepository)
    {
    }

    public function index(Request $request): JsonResponse
    {
        return response()->json($this->customerRepository->paginate($request->all()));
    }

    public function show(User $customer): JsonResponse
    {
        return response()->json($this->customerRepository->findWithOrders($customer->id));
    }
}