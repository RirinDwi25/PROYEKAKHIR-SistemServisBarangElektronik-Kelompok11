<?php
// Same-origin browser only. External API clients use Authorization, not cross-site cookies.
return ['paths'=>['api/*','sanctum/csrf-cookie'],'allowed_methods'=>['*'],
 'allowed_origins'=>[], 'allowed_origins_patterns'=>[], 'allowed_headers'=>['*'],
 'exposed_headers'=>[], 'max_age'=>0, 'supports_credentials'=>false];
