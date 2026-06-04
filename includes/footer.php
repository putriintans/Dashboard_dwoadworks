</div> <!-- End content-wrapper -->

<footer class="footer">
    <p>&copy; 2025 Adventure Works Data Warehouse. Mata Kuliah: Data Warehouse & OLAP</p>
</footer>
</div> <!-- End main-content -->

<script>
    // Toggle Sidebar
    document.getElementById('toggleSidebar').addEventListener('click', function() {
        document.getElementById('sidebar').classList.toggle('collapsed');
        document.querySelector('.main-content').classList.toggle('expanded');
    });

    // Update DateTime
    function updateDateTime() {
        const now = new Date();
        const options = {
            weekday: 'long',
            year: 'numeric',
            month: 'long',
            day: 'numeric',
            hour: '2-digit',
            minute: '2-digit'
        };
        document.getElementById('datetime').textContent = now.toLocaleDateString('en-US', options);
    }
    updateDateTime();
    setInterval(updateDateTime, 60000);
</script>
</body>

</html>