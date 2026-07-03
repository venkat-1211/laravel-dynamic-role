@extends('layouts')

@section('content')
    @include('partials.header')
    <form action="" id="test-form">
        <div class="mb-3">
            <label for="test_input" class="form-label">Test Input</label>
            <input type="text" name="test_input" class="form-control">
        </div>
        <div class="mb-3">
            <label for="test_select" class="form-label">Test Select</label>
            <select name="test_select[]" class="form-select selectWithCheckbox" id="test_select" multiple>
                <option value="1">1</option>
                <option value="2">2</option>
                <option value="3">3</option>
            </select>
        </div>
        <button type="button" class="btn btn-primary" id="test-button">Save</button>
    </form>
@endsection

@push('scripts')
    <script>
       $(document).ready(function() {
    // Initialize form validation once


    // Trigger validation on button click
    $('#test-button').click( function() {
        $('#test-form').validate({
        ignore: [], // Validate hidden fields (e.g., multi-select)
        rules: {
            test_input: {
                required: true
            },
            "test_select[]": {
                required: true
                // minlength: 1 // Uncomment if you want to enforce minimum selections
            }
        },
        messages: {
            test_input: {
                required: "Please enter a value"
            },
            "test_select[]": {
                required: "Please select at least one optionsds"
                // minlength: "Please select at least one option"
            }
        },
        errorPlacement: function(error, element) {
            if (element.hasClass('selectWithCheckbox')) {
                error.insertAfter(element.next('.multi-select-container')); // Adjust for multi-select
            } else {
                error.insertAfter(element);
            }
        },
        submitHandler: function(form) {
            alert('Form is valid and ready to submit!');
        }
    });
        if ($('#test-form').valid()) {
            $('#test-form').submit();
        }
    });
});
    </script>
@endpush