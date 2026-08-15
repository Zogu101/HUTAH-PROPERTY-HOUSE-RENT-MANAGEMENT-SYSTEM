$content = @'
@extends('layouts.app')
@section('content')
'@
Set-Content -Path "resources/views/welcome.blade.php" -Value $content -Encoding UTF8
