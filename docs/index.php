<!DOCTYPE html>
<html lang="en">
  <head>
    <meta charset="UTF-8">
    <title>Unidiner 2 SaaS API Documentation</title>
    <link rel="stylesheet" type="text/css" href="swagger/swagger-ui.css" >
    <link rel="shortcut icon" href="../images/favicon.ico" type="image/x-icon">
    <style>
      html
      {
        box-sizing: border-box;
        overflow: -moz-scrollbars-vertical;
        overflow-y: scroll;
      }

      *,
      *:before,
      *:after
      {
        box-sizing: inherit;
      }

      body
      {
        margin:0;
        background: #fafafa;
      }
      .topbar-wrapper .link { display: none !important; }
      .topbar{
        display: none;
      }
      .version-stamp{
        display: none !important;
      }
      .main .link{
        display: none;
      }
    </style>
  </head>
<?php
$base_url =(isset($_SERVER["HTTPS"]) ? "https://" : "http://").$_SERVER["HTTP_HOST"];
$base_url.=(str_replace(basename($_SERVER["SCRIPT_NAME"]), "", $_SERVER["SCRIPT_NAME"]));
 
$base_url =(str_replace("docs/", "", $base_url));
 
?>
  <body>
    <div id="swagger-ui"></div>

    <script src="swagger/swagger-ui-bundle.js" charset="UTF-8"> </script>
    <script src="swagger/swagger-ui-standalone-preset.js" charset="UTF-8"> </script>
    <script>
    window.onload = function() {
      let base_url = "http://localhost/irestora_plus_update/";
      // Begin Swagger UI call region
      const ui = SwaggerUIBundle({
        url: base_url+"/api/v1/configs/set_swagger_config",
        dom_id: '#swagger-ui',
        validatorUrl: null,
        //docExpansion: 'none',
        presets: [
          SwaggerUIBundle.presets.apis,
          SwaggerUIStandalonePreset
        ],
        plugins: [
          SwaggerUIBundle.plugins.DownloadUrl
        ],
        layout: "StandaloneLayout"
      })
      // End Swagger UI call region
      window.ui = ui
    }
  </script>
  </body>
</html>
