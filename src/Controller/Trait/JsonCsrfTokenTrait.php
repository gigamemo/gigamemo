<?php

namespace App\Controller\Trait;

use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpKernel\Exception\BadRequestHttpException;

trait JsonCsrfTokenTrait
{
    /**
     * Extracts the CSRF token from the JSON body of an AJAX request.
     * Returns a clean 400 if the body is missing, non-JSON, or does not contain a _token,
     * rather than a fatal TypeError on a null array access.
     */
    private function getCsrfTokenFromJson(Request $request): string
    {
        $data = json_decode($request->getContent(), true);

        if (!is_array($data) || !isset($data['_token']) || !is_string($data['_token'])) {
            throw new BadRequestHttpException('Body of Json request invalid : "_token" is waiting.');
        }

        return $data['_token'];
    }
}
