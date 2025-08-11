<?php

namespace App\Traits;

trait ApiResponse
{
    protected function successResponse($data = null, $message = null, $code = 200)
    {
        return response()->json([
            'status' => 'success',
            'message' => $message,
            'data' => $data
        ], $code);
    }

    protected function createdResponse($data = null, $message = '')
    {
        return $this->successResponse($data, $message, 201);
    }

    protected function errorResponse($message = null, $code = 400, $errors = null)
    {
        return response()->json([
            'status' => 'error',
            'message' => $message,
            'errors' => $errors,
        ], $code);
    }

    protected function unauthorizedResponse($message = 'Unauthorized')
    {
        return $this->errorResponse($message, 401);
    }

    protected function forbiddenResponse($message = 'Forbidden')
    {
        return $this->errorResponse($message, 403);
    }

    protected function notFoundResponse($message = 'Not found')
    {
        return $this->errorResponse($message, 404);
    }

    protected function validationErrorResponse($errors, $message = 'Validation failed')
    {
        return $this->errorResponse($message, 422, $errors);
    }

    protected function internalErrorResponse($message = 'Internal server error')
    {
        return $this->errorResponse($message, 500);
    }

    protected function noContentResponse($message = 'No content')
    {
        return $this->successResponse(null, $message, 204);
    }
}
