#!/bin/bash

# Script untuk mengganti referensi CDN dengan file lokal
echo "Replacing CDN references with local files..."

# Ganti Select2 CSS
find resources/views -name "*.blade.php" -exec sed -i '' 's|https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css|{{ asset("assets/offline/select2.min.css") }}|g' {} \;
find resources/views -name "*.blade.php" -exec sed -i '' 's|https://cdn.jsdelivr.net/npm/select2-bootstrap-5-theme@1.3.0/dist/select2-bootstrap-5-theme.min.css|{{ asset("assets/offline/select2-bootstrap-5-theme.min.css") }}|g' {} \;

# Ganti Select2 JS
find resources/views -name "*.blade.php" -exec sed -i '' 's|https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js|{{ asset("assets/offline/select2.min.js") }}|g' {} \;

# Ganti SweetAlert2 CSS
find resources/views -name "*.blade.php" -exec sed -i '' 's|https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.min.css|{{ asset("assets/offline/sweetalert2.min.css") }}|g' {} \;

# Ganti SweetAlert2 JS
find resources/views -name "*.blade.php" -exec sed -i '' 's|https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.min.js|{{ asset("assets/offline/sweetalert2.min.js") }}|g' {} \;
find resources/views -name "*.blade.php" -exec sed -i '' 's|https://cdn.jsdelivr.net/npm/sweetalert2@11|{{ asset("assets/offline/sweetalert2.min.js") }}|g' {} \;

# Ganti Font Awesome
find resources/views -name "*.blade.php" -exec sed -i '' 's|https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css|{{ asset("assets/offline/font-awesome.min.css") }}|g' {} \;

# Ganti Google Fonts
find resources/views -name "*.blade.php" -exec sed -i '' 's|https://fonts.googleapis.com/css2?family=Montserrat:ital,wght@0,300;0,400;0,500;0,600;1,400;1,500;1,600|{{ asset("assets/offline/montserrat.css") }}|g' {} \;

# Ganti Chart.js CSS
find resources/views -name "*.blade.php" -exec sed -i '' 's|https://cdn.jsdelivr.net/npm/chart.js@3.9.1/dist/chart.min.css|{{ asset("assets/offline/chart.min.css") }}|g' {} \;

# Ganti Chart.js JS
find resources/views -name "*.blade.php" -exec sed -i '' 's|https://cdn.jsdelivr.net/npm/chart.js@3.9.1/dist/chart.min.js|{{ asset("assets/offline/chart.min.js") }}|g' {} \;
find resources/views -name "*.blade.php" -exec sed -i '' 's|https://cdn.jsdelivr.net/npm/chart.js|{{ asset("assets/offline/chart.min.js") }}|g' {} \;

# Ganti jQuery
find resources/views -name "*.blade.php" -exec sed -i '' 's|https://code.jquery.com/jquery-3.6.0.min.js|{{ asset("assets/offline/jquery-3.6.0.min.js") }}|g' {} \;
find resources/views -name "*.blade.php" -exec sed -i '' 's|https://code.jquery.com/ui/1.13.2/jquery-ui.min.js|{{ asset("assets/offline/jquery-ui.min.js") }}|g' {} \;
find resources/views -name "*.blade.php" -exec sed -i '' 's|https://code.jquery.com/ui/1.13.2/themes/base/jquery-ui.css|{{ asset("assets/offline/jquery-ui.css") }}|g' {} \;

# Ganti Nunito font di SCSS
find resources/sass -name "*.scss" -exec sed -i '' 's|https://fonts.bunny.net/css?family=Nunito|{{ asset("assets/offline/nunito.css") }}|g' {} \;

echo "CDN references replaced with local assets!"
echo "Note: You may need to manually check and fix some references that don't match exactly"
