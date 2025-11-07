    </div> <!-- .content-area -->
</div> <!-- .main-content -->
</div> <!-- .wrapper -->

<!-- Bootstrap JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

<!-- jQuery -->
<script src="https://code.jquery.com/jquery-3.7.0.min.js"></script>

<!-- DataTables JS -->
<script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/1.13.6/js/dataTables.bootstrap5.min.js"></script>

<!-- Custom Admin JS -->
<script src="js/admin.js"></script>

<script>
// Logout function
async function handleLogout() {
    if (confirm('Are you sure you want to logout?')) {
        try {
            const response = await fetch('../api/logout.php');
            const result = await response.json();

            if (result.success) {
                window.location.href = 'login.php';
            }
        } catch (error) {
            console.error('Logout error:', error);
            window.location.href = 'login.php';
        }
    }
}

// Sidebar toggle
document.getElementById('sidebarToggle')?.addEventListener('click', function() {
    document.getElementById('sidebar').classList.toggle('collapsed');
});

document.getElementById('mobileToggle')?.addEventListener('click', function() {
    document.getElementById('sidebar').classList.toggle('mobile-show');
});
</script>

</body>
</html>
