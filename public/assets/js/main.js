$(document).ready(function() {
    // public search form onchange submit
    $(".search-form select").on('change', function() {
       
    });

    // Load user data when edit button is clicked
    $(document).on('click', '.edit-user-btn', function() {
        // Get all data attributes
        var firstName = $(this).data('firstName') || $(this).attr('data-first-name');
        var lastName = $(this).data('lastName') || $(this).attr('data-last-name');
        var email = $(this).data('email') || $(this).attr('data-email');
        var userId = $(this).data('userId') || $(this).attr('data-user-id');
        var role = $(this).data('role') || $(this).attr('data-role');
        var isActive = $(this).data('isActive') || $(this).attr('data-is-active');
        
        console.log("User Data Loaded:");
        console.log("ID:", userId);
        console.log("First Name:", firstName);
        console.log("Last Name:", lastName);
        console.log("Email:", email);
        console.log("Role:", role);
        console.log("Active:", isActive);
        
        // Now populate the modal form
        populateEditForm(userId, firstName, lastName, email, role, isActive);
    });
    
    $("#type_filter, #role_filter").change(function (e) { 
        $("#userListSearch").submit();
    });
    
});

$(document).ready(function() {
    $("#searchBox").keydown(function (e) { 
        if($("#searchBox").val == ""){
            $("#clearSearch").removeClass("active-btn")
        }else{
             $("#clearSearch").addClass("active-btn")
        }
    });
    $('#clearSearch').click(function() {
        // Clear all form fields
        $('#searchBox').val('');
        $('#type_filter').val('');
        $('#role_filter').val('');
        $('#status_filter').val('');
        
        // Submit the form to refresh results
        $('#userListSearch').submit();
    });
    
    // Optional: Reset form on Escape key press
    $(document).keydown(function(e) {
        if (e.key === 'Escape') {
            $('#clearSearch').click();
        }
    });
    
});

$(document).ready(function () {
    $('#coursesTable').DataTable({
        paging: true,
        searching: true,
        ordering: true,
        pageLength: 10
    });
});

$(document).ready(function () {
    $("#mobmenuToggle").click(function () {
        // when clicked, toggle the 'active' class on the mobile menu and the 'no-scroll' class on the body
        $("#mobileMenu").toggleClass("active");
        $("body").toggleClass("no-scroll");
        $(".mob-menu-cover").toggleClass("active");
    });
    // Close the mobile menu when clicking outside of it
    $(document).click(function (event) {
        if (!$(event.target).closest("#mobileMenu, #mobmenuToggle").length) {
            $("#mobileMenu").removeClass("active");
            $("body").removeClass("no-scroll");
            $(".mob-menu-cover").removeClass("active");
        }
    });
});
