<?php 
namespace App\Http\Controllers\Api\V1\Post;

use App\Http\Requests\Post\PostCatalogue\BulkDestroyRequest;
use App\Http\Requests\Post\PostCatalogue\BulkStoreRequest;
use App\Http\Requests\Post\PostCatalogue\BulkUpdateRequest;
use App\Http\Requests\Post\PostCatalogue\StoreRequest;
use App\Http\Requests\Post\PostCatalogue\UpdateRequest;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use App\Services\Interfaces\Post\PostCatalogueServicesInterface as PostCatalogueServices;
use App\Http\Resources\ApiResource;
use App\Http\Resources\Post\PostCatalogueResource;
use Illuminate\Http\Response;
use App\Http\Controllers\Api\V1\BaseController;



class PostCatalogueController extends BaseController {
    protected $services;
    public function __construct(PostCatalogueServices $services){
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
            'model' => new PostCatalogueResource($resource),
            'collection' => PostCatalogueResource::collection($resource),
        };
    }
}
