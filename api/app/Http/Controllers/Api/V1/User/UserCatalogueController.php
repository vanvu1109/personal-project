<?php 
namespace App\Http\Controllers\Api\V1\User;

use App\Http\Requests\User\UserCatalogue\BulkDestroyRequest;
use App\Http\Requests\User\UserCatalogue\BulkStoreRequest;
use App\Http\Requests\User\UserCatalogue\BulkUpdateRequest;
use Illuminate\Http\Request;
use App\Http\Requests\User\UserCatalogue\StoreRequest;
use App\Http\Requests\User\UserCatalogue\UpdateRequest;
use Illuminate\Http\JsonResponse;
use App\Services\Interfaces\User\UserCatalogueServicesInterface as UserCatalogueServices;
use App\Http\Resources\ApiResource;
use App\Http\Resources\User\UserCatalogueResource;
use Illuminate\Http\Response;
use App\Http\Controllers\Api\V1\BaseController;
class UserCatalogueController extends BaseController {
    protected $services;
    public function __construct(UserCatalogueServices $services){
        $this->services = $services;
        parent::__construct($services);
    }

    public function store(StoreRequest $request):JsonResponse{
        $response = $this->getResource($this->services->save($request), 'model');
        return ApiResource::ok($response, 'Thêm mới nhóm thành công', Response::HTTP_CREATED);
    }

    public function bulkstore(BulkStoreRequest $request):JsonResponse{
        $record = count($request->input('data'));
        $response = $this->services->bulkSave($request, action: 'store');
        return ApiResource::ok($response, "Thêm {$record} người dùng thành công", Response::HTTP_CREATED);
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
            'model' => new UserCatalogueResource($resource),
            'collection' => UserCatalogueResource::collection($resource),
        };
    }


}
