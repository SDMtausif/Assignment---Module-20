<?php
/*
 * Merge this into the existing withExceptions(function (Exceptions $exceptions) { ... })
 * callback in bootstrap/app.php. Do not replace the complete bootstrap/app.php file.
 *
 * Required imports:
 * use Illuminate\Auth\AuthenticationException;
 * use Illuminate\Auth\Access\AuthorizationException;
 * use Illuminate\Database\Eloquent\ModelNotFoundException;
 * use Illuminate\Validation\ValidationException;
 * use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;
 * use Symfony\Component\HttpKernel\Exception\TooManyRequestsHttpException;
 * use App\Support\ApiResponse;
 */
$exceptions->render(function (ValidationException $e, $request) {
    if ($request->is('api/*')) {
        return ApiResponse::error('Validation failed.', 422, $e->errors());
    }
});

$exceptions->render(function (AuthenticationException $e, $request) {
    if ($request->is('api/*')) {
        return ApiResponse::error('Unauthenticated.', 401);
    }
});

$exceptions->render(function (AuthorizationException $e, $request) {
    if ($request->is('api/*')) {
        return ApiResponse::error('Forbidden.', 403);
    }
});

$exceptions->render(function (ModelNotFoundException|NotFoundHttpException $e, $request) {
    if ($request->is('api/*')) {
        return ApiResponse::error('Resource not found.', 404);
    }
});

$exceptions->render(function (TooManyRequestsHttpException $e, $request) {
    if ($request->is('api/*')) {
        return ApiResponse::error('Too many requests.', 429);
    }
});
