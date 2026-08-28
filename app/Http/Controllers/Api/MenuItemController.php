<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreMenuItemRequest;
use App\Http\Requests\UpdateMenuItemRequest;
use App\Http\Resources\MenuItemResource;
use App\Models\Category;
use App\Models\MenuItem;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

class MenuItemController extends Controller
{
    public function index(Request $request): AnonymousResourceCollection
    {
        $items = MenuItem::query()
            ->with(['category', 'branch'])
            ->when($request->has('available'), fn ($query) => $query->where('is_available', $request->boolean('available')))
            ->when($request->integer('branch_id'), fn ($query, $branchId) => $query->where('branch_id', $branchId))
            ->orderBy('name')
            ->paginate($request->integer('per_page', 15))->withQueryString();

        return MenuItemResource::collection($items);
    }

    public function store(StoreMenuItemRequest $request): JsonResponse
    {
        $item = MenuItem::create($request->validated())->load(['category', 'branch']);

        return (new MenuItemResource($item))
            ->response()
            ->setStatusCode(201);
    }

    public function show(MenuItem $menuItem): MenuItemResource
    {
        return new MenuItemResource($menuItem->load(['category', 'branch']));
    }

    public function update(UpdateMenuItemRequest $request, MenuItem $menuItem): MenuItemResource
    {
        $menuItem->update($request->validated());

        return new MenuItemResource($menuItem->refresh()->load(['category', 'branch']));
    }

    public function destroy(MenuItem $menuItem): JsonResponse
    {
        $menuItem->delete();

        return response()->json(null, 204);
    }

    public function byCategory(string $category): AnonymousResourceCollection
    {
        $categoryModel = Category::query()
            ->where('slug', $category)
            ->orWhere('id', $category)
            ->firstOrFail();

        return MenuItemResource::collection(
            $categoryModel->menuItems()->with(['category', 'branch'])->orderBy('name')->paginate(15)
        );
    }
}
