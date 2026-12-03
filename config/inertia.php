<?php
// Client-side rendering only. No additional SSR server is needed.
return [
 'ssr'=>['enabled'=>false],
 'pages'=>['paths'=>[resource_path('js/Pages')],'extensions'=>['vue'],'ensure_pages_exist'=>true],
 'history'=>['encrypt'=>true],
];
