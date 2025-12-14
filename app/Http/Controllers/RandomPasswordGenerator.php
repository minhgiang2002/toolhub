<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class RandomPasswordGenerator extends Controller
{
    public function generate(Request $req)
    {
       $len = max(6, min(128, (int)$req->input('length', 16)));

        $opts = [
            'lower'  => filter_var($req->input('lower', true), FILTER_VALIDATE_BOOLEAN),
            'upper'  => filter_var($req->input('upper', true), FILTER_VALIDATE_BOOLEAN),
            'number' => filter_var($req->input('number', true), FILTER_VALIDATE_BOOLEAN),
            'symbol' => filter_var($req->input('symbol', true), FILTER_VALIDATE_BOOLEAN),
        ];

        $lower   = 'abcdefghijklmnopqrstuvwxyz';
        $upper   = 'ABCDEFGHIJKLMNOPQRSTUVWXYZ';
        $number  = '0123456789';
        $symbol  = '!@#$%^&*()-_=+[]{};:,.<>?/~`|\\';

        $charset = '';
        if ($opts['lower'])  $charset .= $lower;
        if ($opts['upper'])  $charset .= $upper;
        if ($opts['number']) $charset .= $number;
        if ($opts['symbol']) $charset .= $symbol;

        if ($charset === '') {
            return response()->json(['error' => 'No charset'], 400);
        }

        $pass = '';
        for ($i = 0; $i < $len; $i++) {
            $pass .= $charset[random_int(0, strlen($charset) - 1)];
        }

        return response()->json([
            'password' => $pass
        ]);
    }
}
