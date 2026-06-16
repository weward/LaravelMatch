<?php

namespace App\Concerns;

use Illuminate\Http\Exceptions\HttpResponseException;

trait UsesCustomPolicyResponses
{
    /**
     * Throw HttpResponseException for xhr response
     * 
     * @param string  $message
     * @param int  $status
     * 
     * @return void
     */
    private function toJsonResponse($message = 'Unauthorized.', $status = 403)
    {
        throw new HttpResponseException(
            response()->json([
                'errors' => $message
            ], $status)
        );
    }
}
