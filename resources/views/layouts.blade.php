<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Laravel Project</title>
    
    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <style>
        body {
            font-family: Arial, sans-serif;
        }
        .sidebar {
            width: 250px;
            height: 100vh;
            position: fixed;
            background: #2c3e50;
            color: #fff;
            transition: all 0.3s;
            z-index: 1000;
        }
        .sidebar a {
            color: #fff;
            padding: 12px 20px;
            display: block;
            text-decoration: none;
        }
        .sidebar a:hover, .sidebar .active {
            background: #1abc9c;
        }
        .content {
            margin-left: 250px;
            padding: 20px;
            transition: all 0.3s;
        }
        @media (max-width: 992px) {
            .sidebar {
                width: 100%;
                height: auto;
                position: relative;
            }
            .content {
                margin-left: 0;
            }
        }

        /* Success Alert */
        @keyframes flipFadeOut {
            0% {
                opacity: 1;
                transform: rotateY(0deg) scale(1);
                box-shadow: 0 0 15px rgba(255, 69, 0, 0.8); /* Orange glow */
            }
            50% {
                opacity: 0.5;
                transform: rotateY(90deg) scale(0.9);
                box-shadow: 0 0 25px rgba(255, 69, 0, 0.5);
            }
            100% {
                opacity: 0;
                transform: rotateY(180deg) scale(0.7);
                box-shadow: 0 0 30px rgba(255, 69, 0, 0);
            }
        }

        .flip-fade-out {
            animation: flipFadeOut 3s ease-in-out forwards;
        }

        /* List Group */

        .list-group-item {
            border-left: 4px solid #007bff;
            transition: all 0.3s ease;
        }

        .list-group-item:hover {
            background-color: #f1f1f1;
            border-left: 4px solid #28a745;
        }

        /* Select box */
        .multi-select-container {
            display: inline-block;
            position: relative;
        }

        .multi-select-menu {
            position: absolute;
            left: 0;
            top: 0.8em;
            float: left;
            min-width: 100%;
            background: #fff;
            margin: 1em 0;
            padding: 0.4em 0;
            border: 1px solid #aaa;
            box-shadow: 0 1px 3px rgba(0, 0, 0, 0.2);
            display: none;
        }

        .multi-select-menu input {
            margin-right: 0.3em;
            vertical-align: 0.1em;
        }

        .multi-select-button {
            display: inline-block;
            font-size: 0.875em;
            padding: 0.2em 0.6em;
            max-width: 20em;
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
            vertical-align: -0.5em;
            background-color: #fff;
            border: 1px solid #aaa;
            border-radius: 4px;
            box-shadow: 0 1px 3px rgba(0, 0, 0, 0.2);
            cursor: default;
        }

        .multi-select-button:after {
            content: "";
            display: inline-block;
            width: 0;
            height: 0;
            border-style: solid;
            border-width: 0.4em 0.4em 0 0.4em;
            border-color: #999 transparent transparent transparent;
            margin-left: 0.4em;
            vertical-align: 0.1em;
        }

        .multi-select-container--open .multi-select-menu { display: block; }

        .multi-select-container--open .multi-select-button:after {
            border-width: 0 0.4em 0.4em 0.4em;
            border-color: transparent transparent #999 transparent;
        }

        /* Arrow collapse */
        /* Sidebar Container */
        #dynamic-menus {
            background: #2c3e50;          /* Dark sidebar background */
            color: #ecf0f1;               /* Light text color */
            font-family: Arial, sans-serif;
            padding: 20px;
            font-size: 15px;
        }

        /* Scope all styling inside #dynamic-menus */
        #dynamic-menus .list-group-item {
            background: transparent;
            color: #ffffff;
            border: none;
            padding: 15px 20px;
            font-weight: bold;
            display: flex;
            justify-content: space-between;
            align-items: center;
            cursor: pointer;
            transition: all 0.3s ease;
            border-radius: 8px;
        }

        /* Hover Effect */
        #dynamic-menus .list-group-item:hover {
            background: #34495e;            /* Slightly darker hover */
            color: #ffffff;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.2);  /* Smooth shadow effect */
        }

        /* Active Menu */
        #dynamic-menus .list-group-item.active {
            background: #2980b9;            /* Active menu color */
            color: #ffffff;
        }

        /* Collapsible Menu Items */
        #dynamic-menus .list-group-item a {
            color: #bdc3c7;                /* Link color */
            padding: 12px 25px;
            text-decoration: none;
            display: block;
            transition: all 0.3s ease;
            border-radius: 5px;
        }

        /* Hover Effect for Links */
        #dynamic-menus .list-group-item a:hover {
            background: #1abc9c;           /* Light green background on hover */
            color: #ffffff;            
        }

        /* Arrow Styling */
        #dynamic-menus .arrow {
            transition: transform 0.3s ease;
            font-size: 14px;
        }

        /* Rotate Arrow on Collapse */
        #dynamic-menus .rotate {
            transform: rotate(90deg);
        }

        /* Collapsible Section */
        #dynamic-menus .collapse {
            background: #34495e;           /* Slightly lighter background */
            border-left: 4px solid #2980b9; /* Blue left border */
            padding: 10px 0;
            border-radius: 5px;
            margin: 10px 0;
        }

        /* Child Items (Indented Links) */
        #dynamic-menus .collapse .list-group-item {
            padding-left: 40px;            /* Indent child items */
            color: #ecf0f1;        
        }

        /* Child Link Styling */
        #dynamic-menus .list-group a {
            color: #ecf0f1;                /* White links */
            font-size: 14px;
            padding: 10px 25px;
            transition: all 0.3s;
        }

        /* Child Link Hover */
        #dynamic-menus .list-group a:hover {
            background: #3498db;            /* Blue hover */
            color: #fff;
        }

        /* Add subtle rounded corners and spacing */
        #dynamic-menus .list-group-item, 
        #dynamic-menus .collapse {
            border-radius: 8px;
            margin-bottom: 10px;
        }

        /* Smooth Transition on Collapse */
        #dynamic-menus .collapse.show {
            transition: all 0.5s ease-in-out;
        }


    </style>
</head>
<body>

@include('partials.sidebar')

<div class="content">
    @yield('content')
</div>

<!-- Bootstrap 5 JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/jquery-validate/1.19.5/jquery.validate.min.js"></script>
<script src="{{ asset('assets/js/jquery.multi-select.js') }}"></script>
<script>
$(document).ready(function () {

    $('input[type="text"]').on('keypress', function(event) {
        var regex = new RegExp("^[a-zA-Z0-9]*$");
        var key = String.fromCharCode(!event.charCode ? event.which : event.charCode);
        $(this).siblings('.text-danger').remove();
        if (!regex.test(key)) {
            event.preventDefault();
            $(this).after('<span class="text-danger">Not allowed for any special characters</span>');
            return false;
        }
    });

    $('.selectWithCheckbox').multiSelect();

    // Button click validation
    // $('button[type="submit"]').click(function (event) {
    //     // Remove existing validation messages
    //     $('.text-danger').remove();

    //     $('.selectWithCheckbox').each(function () {
    //         event.preventDefault();  // Prevent form submission initially
    //         const selectedOptions = $(this).val();

    //         // Check if no options are selected
    //         if (!selectedOptions || selectedOptions.length === 0) {
    //             // Append validation message below the select box
    //             $(this).closest('.mb-3').append('<div class="text-danger mt-1">Please select at least one options</div>');
    //         } else {
    //             $(this).closest('form').submit();
    //         }
    //     });
    // });

    setTimeout(function () {
        $('#successAlert').addClass('flip-fade-out');

        // Remove the alert after animation ends
        setTimeout(function () {
            $('#successAlert').remove();
        }, 3000);  // Match animation duration
    }, 1000);
});
</script>
@stack('scripts')
<!-- <script>
    $(document).ready(function () {
        $('.locationSelect').change(function () {
            let ids = $(this).val();

            if (ids && ids.length > 0) {
                $.ajax({
                    url: '/location-dropdowns',
                    method: 'GET',
                    data: { ids: ids },
                    dataType: 'json',
                    success: function (data) {
                        updateSidebarMenus(data);
                    },
                    error: function (xhr) {
                        console.error("Error:", xhr.responseText);
                    }
                });
            } else {
                clearSidebar();
            }
        });

        function updateSidebarMenus(data) {
            const sidebar = $('#dynamic-menus');

            // Clear existing menus
            sidebar.empty();

            // Add Clients
            if (data.clients.length) {
                sidebar.append('<h5 class="text-secondary mt-3">Clients</h5>');
                data.clients.forEach(client => {
                    sidebar.append(`<a href="/clients/${client.id}" class="dynamic-menu">${client.name}</a>`);
                });
            }

            // Add Sites
            if (data.sites.length) {
                sidebar.append('<h5 class="text-secondary mt-3">Sites</h5>');
                data.sites.forEach(site => {
                    sidebar.append(`<a href="/sites/${site.id}" class="dynamic-menu">${site.name}</a>`);
                });
            }

            // Add Agencies
            if (data.agencies.length) {
                sidebar.append('<h5 class="text-secondary mt-3">Agencies</h5>');
                data.agencies.forEach(agency => {
                    sidebar.append(`<a href="/agencies/${agency.id}" class="dynamic-menu">${agency.name}</a>`);
                });
            }
        }

        function clearSidebar() {
            $('#dynamic-menus').empty();
        }
    });
</script> -->
<script>
    // $(document).ready(function () {

    //     var locationIds = localStorage.getItem('locationIds');

    //     if (locationIds) {
    //         let ids = JSON.parse(locationIds);  // Parse IDs from local storage

    //         if (ids && ids.length > 0) {
    //             $.ajax({
    //                 url: '/location-dropdowns',
    //                 method: 'GET',
    //                 data: { ids: ids },
    //                 dataType: 'json',
    //                 success: function (data) {
    //                     updateSidebarMenus(data);  // Append sidebar menus
    //                 },
    //                 error: function (xhr) {
    //                     console.error("Error:", xhr.responseText);
    //                 }
    //             });
    //         } else {
    //             clearSidebar();
    //         }
    //     } else {
    //         clearSidebar();
    //     }

    //     $('.locationSelect').change(function () {
    //         let ids = $(this).val();
            
    //         // Save selected location IDs in local storage
    //         localStorage.setItem('locationIds', JSON.stringify(ids));

    //         // Redirect to `/` to load sidebar dynamically after reload
    //         window.location.replace("/");
    //     });

    //     function updateSidebarMenus(data) {
    //         const sidebar = $('#dynamic-menus');
    //         sidebar.empty();  // Clear existing menus

    //         // Append Clients
    //         if (data.clients && data.clients.length) {
    //             sidebar.append('<h5 class="text-secondary mt-3 clients-toggle">Clients</h5>');
    //             sidebar.append('<div class="empty-div">');
    //             data.clients.forEach(client => {
    //                 sidebar.append(`<a href="{{ route('clients.show', '') }}/${client.id}" class="dynamic-menu">${client.name}</a>`);
    //             });
    //             sidebar.append('</div>');
    //         }

    //         // Append Sites
    //         if (data.sites && data.sites.length) {
    //             sidebar.append('<h5 class="text-secondary mt-3">Sites</h5>');
    //             data.sites.forEach(site => {
    //                 sidebar.append(`<a href="{{ route('sites.show', '') }}/${site.id}" class="dynamic-menu">${site.name}</a>`);
    //             });
    //         }

    //         // Append Agencies
    //         if (data.agencies && data.agencies.length) {
    //             sidebar.append('<h5 class="text-secondary mt-3">Agencies</h5>');
    //             data.agencies.forEach(agency => {
    //                 sidebar.append(`<a href="{{ route('agencies.show', '') }}/${agency.id}" class="dynamic-menu">${agency.name}</a>`);
    //             });
    //         }
    //     }

    //     function clearSidebar() {
    //         $('#dynamic-menus').empty();
    //     }

    //     $(".clients-toggle").click(function(){
    //         $(".empty-div").toggle();
    //     });
    // });
    $(document).ready(function () {

        $('#editModal').on('hidden.bs.modal', function () {
            window.location.reload();
        });

        $('#createModal').on('hidden.bs.modal', function () {
            window.location.reload();
        });

        const locationIds = localStorage.getItem('locationIds');

        if (locationIds) {
            let ids = JSON.parse(locationIds);  // Parse IDs from local storage

            // Pre-select the saved locations in the dropdown
            if (ids && ids.length > 0) {
                $('.locationSelect').val(ids).trigger('change');  // Pre-select stored values
            }

            if (ids && ids.length > 0) {
                $.ajax({
                    url: '/location-dropdowns',
                    method: 'GET',
                    data: { ids: ids },
                    dataType: 'json',
                    success: function (data) {
                        updateSidebarMenus(data);  // Append sidebar menus
                    },
                    error: function (xhr) {
                        console.error("Error:", xhr.responseText);
                    }
                });
            } else {
                clearSidebar();
            }
        } else {
            clearSidebar();
        }

        $('#headerLocationSelect ').change(function () {
            let ids = $(this).val();

            // Save selected location IDs in local storage
            localStorage.setItem('locationIds', JSON.stringify(ids));

            // Navigate to `/` to reload the page and dynamically load sidebar
            window.location.replace("/");
        });

        function updateSidebarMenus(data) {
            const sidebar = $('#dynamic-menus');
            sidebar.empty();  // Clear existing menus

            // Append Clients
            if (data.clients && data.clients.length) {
                const clientsId = 'collapseClients';

                sidebar.append(`
                    <div class="list-group-item">
                        <h5 class="text-secondary d-flex justify-content-between align-items-center"
                            data-bs-toggle="collapse" data-bs-target="#${clientsId}" aria-expanded="false" aria-controls="${clientsId}">
                            Clients <i class="fas fa-chevron-right arrow"></i>
                        </h5>
                        <div class="collapse" id="${clientsId}">
                            <div class="list-group mt-2"></div>
                        </div>
                    </div>
                `);

                const clientsContainer = $(`#${clientsId} .list-group`);

                data.clients.forEach(client => {
                    clientsContainer.append(`
                        <a href="/clients/${client.id}" 
                        class="list-group-item list-group-item-action">
                        ${client.name}
                        </a>
                    `);
                });
            }

            // Append Sites
            if (data.sites && data.sites.length) {
                const sitesId = 'collapseSites';

                sidebar.append(`
                    <div class="list-group-item">
                        <h5 class="text-secondary d-flex justify-content-between align-items-center"
                            data-bs-toggle="collapse" data-bs-target="#${sitesId}" aria-expanded="false" aria-controls="${sitesId}">
                            Sites <i class="fas fa-chevron-right arrow"></i>
                        </h5>
                        <div class="collapse" id="${sitesId}">
                            <div class="list-group mt-2"></div>
                        </div>
                    </div>
                `);

                const sitesContainer = $(`#${sitesId} .list-group`);

                data.sites.forEach(site => {
                    sitesContainer.append(`
                        <a href="/sites/${site.id}" 
                        class="list-group-item list-group-item-action">
                        ${site.name}
                        </a>
                    `);
                });
            }

            // Append Agencies
            if (data.agencies && data.agencies.length) {
                const agenciesId = 'collapseAgencies';

                sidebar.append(`
                    <div class="list-group-item">
                        <h5 class="text-secondary d-flex justify-content-between align-items-center"
                            data-bs-toggle="collapse" data-bs-target="#${agenciesId}" aria-expanded="false" aria-controls="${agenciesId}">
                            Agencies <i class="fas fa-chevron-right arrow"></i>
                        </h5>
                        <div class="collapse" id="${agenciesId}">
                            <div class="list-group mt-2"></div>
                        </div>
                    </div>
                `);

                const agenciesContainer = $(`#${agenciesId} .list-group`);

                data.agencies.forEach(agency => {
                    agenciesContainer.append(`
                        <a href="/agencies/${agency.id}" 
                        class="list-group-item list-group-item-action">
                        ${agency.name}
                        </a>
                    `);
                });
            }

            bindCollapseEvents();
        }

        function clearSidebar() {
            $('#dynamic-menus').empty();
        }

        function bindCollapseEvents() {
            // Collapse event delegation
            $(document).on('click', '[data-bs-toggle="collapse"]', function () {
                const arrow = $(this).find('.arrow');

                // Toggle arrow rotation
                arrow.toggleClass('rotate');

                // Automatically close other sections
                $('[data-bs-toggle="collapse"]').not(this).each(function () {
                    const target = $($(this).data('bs-target'));

                    if (target.hasClass('show')) {
                        target.collapse('hide');
                        $(this).find('.arrow').removeClass('rotate');
                    }
                });
            });

            // Reinitialize Bootstrap collapse
            const collapseElements = document.querySelectorAll('.collapse');
            collapseElements.forEach(el => {
                new bootstrap.Collapse(el, { toggle: false });
            });
        }
    });
    

</script>

</body>
</html>
