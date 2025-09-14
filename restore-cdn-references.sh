#!/bin/bash

# Script untuk mengembalikan referensi CDN (restore dari assets offline)
echo "Restoring CDN references..."

# Restore Select2 CSS
find resources/views -name "*.blade.php" -exec sed -i '' 's|{{ asset("assets/offline/select2.min.css") }}|https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css|g' {} \;
find resources/views -name "*.blade.php" -exec sed -i '' 's|{{ asset("assets/offline/select2-bootstrap-5-theme.min.css") }}|https://cdn.jsdelivr.net/npm/select2-bootstrap-5-theme@1.3.0/dist/select2-bootstrap-5-theme.min.css|g' {} \;

# Restore Select2 JS
find resources/views -name "*.blade.php" -exec sed -i '' 's|{{ asset("assets/offline/select2.min.js") }}|https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js|g' {} \;

# Restore SweetAlert2 CSS
find resources/views -name "*.blade.php" -exec sed -i '' 's|{{ asset("assets/offline/sweetalert2.min.css") }}|https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.min.css|g' {} \;

# Restore SweetAlert2 JS
find resources/views -name "*.blade.php" -exec sed -i '' 's|{{ asset("assets/offline/sweetalert2.min.js") }}|https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.min.js|g' {} \;

# Restore Font Awesome
find resources/views -name "*.blade.php" -exec sed -i '' 's|{{ asset("assets/offline/font-awesome.min.css") }}|https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css|g' {} \;

# Restore Google Fonts
find resources/views -name "*.blade.php" -exec sed -i '' 's|{{ asset("assets/offline/montserrat.css") }}|https://fonts.googleapis.com/css2?family=Montserrat:ital,wght@0,300;0,400;0,500;0,600;1,400;1,500;1,600|g' {} \;

# Restore Chart.js CSS
find resources/views -name "*.blade.php" -exec sed -i '' 's|{{ asset("assets/offline/chart.min.css") }}|https://cdn.jsdelivr.net/npm/chart.js@3.9.1/dist/chart.min.css|g' {} \;

# Restore Chart.js JS
find resources/views -name "*.blade.php" -exec sed -i '' 's|{{ asset("assets/offline/chart.min.js") }}|https://cdn.jsdelivr.net/npm/chart.js@3.9.1/dist/chart.min.js|g' {} \;

# Restore jQuery
find resources/views -name "*.blade.php" -exec sed -i '' 's|{{ asset("assets/offline/jquery-3.6.0.min.js") }}|https://code.jquery.com/jquery-3.6.0.min.js|g' {} \;
find resources/views -name "*.blade.php" -exec sed -i '' 's|{{ asset("assets/offline/jquery-ui.min.js") }}|https://code.jquery.com/ui/1.13.2/jquery-ui.min.js|g' {} \;
find resources/views -name "*.blade.php" -exec sed -i '' 's|{{ asset("assets/offline/jquery-ui.css") }}|https://code.jquery.com/ui/1.13.2/themes/base/jquery-ui.css|g' {} \;

# Restore Nunito font di SCSS
find resources/sass -name "*.scss" -exec sed -i '' 's|{{ asset("assets/offline/nunito.css") }}|https://fonts.bunny.net/css?family=Nunito|g' {} \;

echo "CDN references restored!"
echo "Note: You may need to manually check and fix some references that don't match exactly"
