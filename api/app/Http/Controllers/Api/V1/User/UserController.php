<?php 
namespace App\Http\Controllers\Api\V1\User;

use App\Http\Requests\User\User\BulkDestroyRequest;
use App\Http\Requests\User\User\BulkStoreRequest;
use App\Http\Requests\User\User\BulkUpdateRequest;
use App\Http\Requests\User\User\StoreRequest;
use App\Http\Requests\User\User\UpdateRequest;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use App\Services\Interfaces\User\UserServicesInterface as UserServices;
use App\Http\Resources\ApiResource;
use App\Http\Resources\User\UserResource;
use Illuminate\Http\Response;
use App\Http\Controllers\Api\V1\BaseController;
class UserController extends BaseController {
    protected $services;
    public function __construct(UserServices $services){
        $this->services = $services;
        parent::__construct($services);
    }

    public function store(StoreRequest $request):JsonResponse{
        $response = $this->getResource($this->services->save($request), 'model');
        return ApiResource::ok($response, 'Thêm người dùng thành công', Response::HTTP_CREATED);
    }

    public function bulkstore(BulkStoreRequest $request):JsonResponse{
        $record = count($request->input('data'));
        $response = $this->services->bulkSave($request, action: 'store');
        return ApiResource::messages( "Thêm {$record} người dùng thành công", Response::HTTP_CREATED);
    }

    public function update(UpdateRequest $request, int $id = 0):JsonResponse{
        $response = $this->getResource($this->services->save($request, $id), 'model');
        return ApiResource::ok($response, 'Câp nhật người dùng thành công');
    }

    public function bulkupdate(BulkUpdateRequest $request):JsonResponse{
        $record = count($request->input('data'));
        $response = $this->services->bulkSave($request, action: 'update');
        return ApiResource::messages("Câp nhật {$record} người dùng thành công", Response::HTTP_CREATED);
    }

    public function destroy(int $id = 0):JsonResponse{
        $response = $this->services->delete($id);
        return ApiResource::messages('Xóa người dùng thành công');
    }

    public function bulkDestroy(BulkDestroyRequest $request):JsonResponse{
        $record = count($request->input('ids'));
        $response = $this->services->bulkDelete($request);
        return ApiResource::messages("Xóa {$record} người dùng thông");
    }
    
    protected function getResource($resource, string $option = 'collection'){
        return match($option){
            'model' => new UserResource($resource),
            'collection' => UserResource::collection($resource),
        };
    }
}
