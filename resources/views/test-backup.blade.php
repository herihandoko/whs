<!DOCTYPE html>
<html>
<head>
    <title>Test Backup</title>
    <script src="{{ asset("assets/offline/jquery-3.6.0.min.js") }}"></script>
</head>
<body>
    <h1>Test Backup Functionality</h1>
    
    <div id="debug-info">
        <h3>Debug Info:</h3>
        <p>Route: {{ route('test-backup-create') }}</p>
    </div>
    
    <form method="POST" action="{{ route('test-backup-create') }}" id="test-form">
        <input type="hidden" name="type" value="structure">
        <input type="hidden" name="description" value="Test from simple form">
        <button type="submit" id="test-btn">Test Backup</button>
    </form>
    
    <button id="test-js">Test JavaScript</button>
    <button id="test-ajax">Test AJAX Backup</button>
    
    <div id="result"></div>
    
    <script>
        console.log('=== TEST BACKUP JS LOADED ===');
        
        if (typeof $ === 'undefined') {
            console.error('jQuery not loaded!');
            alert('jQuery not loaded!');
        } else {
            console.log('jQuery loaded:', $.fn.jquery);
        }
        
        $('#test-js').on('click', function() {
            console.log('Test JS button clicked');
            alert('JavaScript working!');
        });
        
        $('#test-form').on('submit', function(e) {
            console.log('=== FORM SUBMIT ===');
            console.log('Form action:', $(this).attr('action'));
            console.log('Form data:', $(this).serialize());
            console.log('Allowing form to submit...');
        });
        
        $('#test-btn').on('click', function(e) {
            console.log('=== BUTTON CLICK ===');
            console.log('Button clicked');
        });
        
        $('#test-ajax').on('click', function() {
            console.log('=== AJAX BACKUP TEST ===');
            
            $.ajax({
                url: '{{ route('test-backup-create') }}',
                method: 'POST',
                data: {
                    type: 'structure',
                    description: 'Test AJAX backup'
                },
                success: function(res) {
                    console.log('AJAX success:', res);
                    $('#result').html('<div style="color: green;">Success: ' + res.message + '</div>');
                },
                error: function(xhr) {
                    console.log('AJAX error:', xhr);
                    $('#result').html('<div style="color: red;">Error: ' + xhr.responseText + '</div>');
                }
            });
        });
        
        console.log('=== TEST BACKUP JS READY ===');
    </script>
</body>
</html> 