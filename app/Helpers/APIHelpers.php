<?php

namespace App\Helpers;

use App\Models\itemPackage;

class APIHelpers
{
    public static function createAPIResponse($is_error, $code, $message, $content, $branchCode, $dateCreated, $image)
    {

        $result = [];

        if ($is_error) {
            $result['success'] = false;
            $result['code'] = $code;
            $result['message'] = $message;
        } else {
            $result['success'] = true;
            $result['code'] = $code;
            $result['branchCode'] = $branchCode;
            $result['dateCreated'] = $dateCreated;
            $result['image'] = $image;
            if ($content == null) {
                $result['message'] = $message;
            } else {
                $result['kitItem'] = $content;
            }
        }
        return $result;
    }
    public static function createConcerResponse($is_error, $code, $message, $content)
    {

        $result = [];

        if ($is_error) {
            $result['success'] = false;
            $result['code'] = $code;
            $result['message'] = $message;
        } else {
            $result['success'] = true;
            $result['code'] = $code;
            $result['message'] = $message;
        }
        return $result;
    }

    public static function createAPIResponse2($is_error, $code, $message, $content, $itemcode, $itemName, $image)
    {

        $result = [];

        if ($is_error) {
            $result['success'] = false;
            $result['code'] = $code;
            $result['message'] = $message;
        } else {
            $result['success'] = true;
            $result['code'] = $code;

            if ($content == null) {
                $result['message'] = $message;
            } else {
                $result['kitItem'] = $content;
            }
        }
        return $result;
    }
}
