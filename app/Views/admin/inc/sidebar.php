<!-- side bar -->
 <!-- autuer verication with redirection to 404 page with error -->
  <?php if (!session()->get('user_id')) : ?>
    <script>
        window.location.href = "<?= base_url('/404') ?>";
    </script>
    <?php endif; ?>
<aside class="sidebar col-sm-2">
    <div class="sidebar-header">
        <h3><i class="bi bi-shield-shaded"></i> Admin Panel</h3>
    </div>
    <ul class="sidebar-menu">
       <?php 
        function get_last_segment($default = 'home')
            {
                $segments = service('request')->getUri()->getSegments();
                return !empty($segments) ? end($segments) : $default;
            }
       $url = current_url();
    ?>
       
       <li><a href="<?= base_url('/admin/dashboard') ?>" class="<?= get_last_segment($url)=="dashboard"?'active':''?>"><i class="bi bi-speedometer"></i> Dashboard</a></li>
       <li><a href="<?= base_url('/admin/manage-pastpaper') ?>" class="<?= get_last_segment($url)=="manage-pastpaper"?'active':''?>"><i class="bi bi-file-earmark-plus"></i> Add Past Papers</a></li>
       <li><a href="<?= base_url('/admin/pastpaper-list') ?>" class="<?= get_last_segment($url)=="pastpaper-list"?'active':''?>"><i class="bi bi-view-list"></i> Past Papers List</a></li>
       <li><a href="<?= base_url('/admin/approvels') ?>" class="<?= get_last_segment($url)=="approvels"?'active':''?>"><i class="bi bi-patch-check"></i> Past Paper Approvels</a></li>
        <li><a href="<?= base_url('admin/manage-subtags') ?>" class="<?= get_last_segment($url)=="manage-subtags"?'active':''?>"><i class="bi bi-bookmarks-fill"></i>Manage Lookup Data</a></li>
        <li><a href="<?= base_url('admin/manage-users') ?>" class="<?= get_last_segment($url)=="manage-users"?'active':''?>"><i class="bi bi-person-fill-gear"></i> Manage Users</a></li>
        <li><a href="<?= base_url('/admin/manage-notes') ?>" class="<?= get_last_segment($url)=="manage-notes"?'active':''?>"><i class="bi bi-bookmark"></i> Manage Notes</a></li>
        <li><a href="<?= base_url('/admin/settings') ?>" class="<?= get_last_segment($url)=="settings"?'active':''?>"><i class="bi bi-gear"></i> Settings</a></li>
    </ul>
</aside>
<!-- end of side bar -->