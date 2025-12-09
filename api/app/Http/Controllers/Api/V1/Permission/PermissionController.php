<?php 
namespace App\Http\Controllers\Api\V1\Permission;

use App\Http\Requests\Permission\Permission\BulkDestroyRequest;
use App\Http\Requests\Permission\Permission\BulkStoreRequest;
use App\Http\Requests\Permission\Permission\BulkUpdateRequest;
use App\Http\Requests\Permission\Permission\StoreRequest;
use App\Http\Requests\Permission\Permission\UpdateRequest;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use App\Services\Interfaces\Permission\PermissionServicesInterface as PermissionServices;
use App\Http\Resources\ApiResource;
use App\Http\Resources\Permission\PermissionResource;
use Illuminate\Http\Response;
use App\Http\Controllers\Api\V1\BaseController;
class PermissionController extends BaseController {
    protected $services;
    public function __construct(PermissionServices $services){
        $this->services = $services;
        parent::__construct($services);
    }

    public function store(StoreRequest $request):JsonResponse{
        $response = $this->getResource($this->services->save($request), 'model');
        return ApiResource::ok($response, 'Thêm mới quyền thành công', Response::HTTP_CREATED);
    }

    public function bulkstore(BulkStoreRequest $request):JsonResponse{
        $record = count($request->input('data'));
        $response = $this->services->bulkSave($request, action: 'store');
        return ApiResource::ok($response, "Thêm {$record} quyền thành công", Response::HTTP_CREATED);
    }

    public function update(UpdateRequest $request, int $id = 0):JsonResponse{
        $response = $this->getResource($this->services->save($request, $id), 'model');
        return ApiResource::ok($response, 'Câp nhật quyền thành công');
    }

    public function bulkupdate(BulkUpdateRequest $request):JsonResponse{
        $record = count($request->input('data'));
        $response = $this->services->bulkSave($request, action: 'update');
        return ApiResource::messages("Câp nhật {$record} quyền thành công", Response::HTTP_CREATED);
    }

    public function destroy(int $id = 0):JsonResponse{
        $response = $this->services->delete($id);
        return ApiResource::messages('Xóa quyền thành công');
    }

    public function bulkDestroy(BulkDestroyRequest $request):JsonResponse{
        $record = count($request->input('ids'));
        $response = $this->services->bulkDelete($request);
        return ApiResource::messages("Xóa {$record} quyền thông");
    }
    
    protected function getResource($resource, string $option = 'collection'){
        return match($option){
            'model' => new PermissionResource($resource),
            'collection' => PermissionResource::collection($resource),
        };
    }
}
