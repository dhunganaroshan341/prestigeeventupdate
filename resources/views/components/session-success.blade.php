<!-- Success Message -->
@if(session('success'))
<div style="background-color: #d4edda; color: #155724; padding: 10px; margin-bottom: 10px; border-radius: 5px;">
    {{ session('success') }}
</div>
@endif

<!-- Error Message -->
@if(session('error'))
<div style="background-color: #f8d7da; color: #721c24; padding: 10px; margin-bottom: 10px; border-radius: 5px;">
    {{ session('error') }}
</div>
@endif