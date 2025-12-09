<?php
namespace App\Http\Controllers\Api\V1;
use App\Http\Controllers\Controller;
use App\Http\Resources\ApiResource;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Collection;
use Illuminate\Http\Response;
abstract class BaseController extends Controller{
    protected $services;
    public function __construct($services)
    {
        $this->services = $services;
    }

    protected abstract function getResource($resource, string $option = 'collection');

    public function index(Request $request):JsonResponse{
        $response = $this->services->paginate($request);
        $resource = null;
        if($response instanceof LengthAwarePaginator){
            $resource = $response->through(function($item){
                return $this->getResource($item, 'model');
            });
        }else if($response instanceof Collection){
            $resource = $this->getResource($response, 'collection');
        }
            return ApiResource::ok($resource, 'Success', Response::HTTP_OK);
    }

    
    public function show(int $id = 0):JsonResponse{
        $response = $this->getResource($this->services->show($id), 'model');
        return ApiResource::ok($response, 'Lấy thông tin người dùng thành công');
    }

    public function attach(Request $request, int $id= 0 , $relation = ''):JsonResponse{
        $response = $this->services->attachOrDetach($request, $id, $relation, action: 'attach');
        return ApiResource::messages('Đính quan hệ thành công', Response::HTTP_OK);
    }

    public function detach(Request $request, int $id= 0 , $relation = ''):JsonResponse{
        $response = $this->services->attachOrDetach($request, $id, $relation, action: 'detach');
        return ApiResource::messages('Gỡ quan hệ thanh cong', Response::HTTP_OK);
    }

     public function destroy(int $id = 0):JsonResponse{
        $response = $this->services->delete($id);
        return ApiResource::ok($response, 'Xóa người dùng thành công');
    }

    }
