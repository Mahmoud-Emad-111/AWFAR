<?php

namespace App\Http\Resources\Api\v1;

use Illuminate\Http\Resources\Json\JsonResource;

class SuccessResource extends JsonResource
{
    public int $statusCode;

    public function __construct($resource, $statusCode = 200)
    {
        parent::__construct($resource);
        $this->statusCode = $statusCode;
    }

    public function toArray($request)
    {
        return is_array($this->resource) ? $this->resource : ['message' => $this->resource];
    }

    public function toResponse($request)
    {
        $data = is_array($this->resource) ? $this->resource : ['message' => $this->resource];
        return response()->json($data, $this->statusCode);
    }

    public function with($request)
    {
        return [
            'status' => 'success',
        ];
    }

    public function withWrappData($key = 'data')
    {
        return $this->additional([$key => $this->resource]);
    }
}
