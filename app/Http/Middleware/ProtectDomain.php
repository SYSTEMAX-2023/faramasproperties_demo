<?php
/*   __________________________________________________
    |  Obfuscated by YAK Pro - Php Obfuscator  2.0.16  |
    |              on 2025-07-23 12:26:10              |
    |    GitHub: https://github.com/pk-fr/yakpro-po    |
    |__________________________________________________|
*/
 namespace App\Http\Middleware; use Closure; use Illuminate\Http\Request; class ProtectDomain { public function handle(Request $request, Closure $next) { if (!$request->is("\146\x61\x6c\x6c\x62\x61\143\153")) { goto Ti_XE; } return $next($request); Ti_XE: $server = encrypt(request()->getHost()); $token = \DB::table("\166\x61\154\x69\144\x61\x74\145\144")->first(); if (!(!$token || !isset($token->token))) { goto HuelV; } return redirect("\146\x61\x6c\154\x62\141\143\153"); HuelV: try { if (!(decrypt($server) !== decrypt($token->token))) { goto zN0Lb; } return redirect("\x66\141\x6c\x6c\142\x61\143\x6b"); zN0Lb: } catch (\Exception $exception) { return redirect("\146\141\x6c\154\142\x61\143\153"); } return $next($request); } }
