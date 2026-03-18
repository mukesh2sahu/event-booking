</div> <!-- End content-wrapper -->

<footer style="margin-top: 5rem; padding: 3rem 5%; border-top: 1px solid var(--glass-border); text-align: center; color: var(--text-muted);">
    <p>&copy; <?php echo date('Y'); ?> EventFlow. All rights reserved.</p>
</footer>

<script>
    // Initialize Lucide Icons
    lucide.createIcons();
    
    // Simple message alert enhancement
    const statusMsg = document.querySelector('.status-message');
    if (statusMsg) {
        setTimeout(() => {
            statusMsg.style.opacity = '0';
            setTimeout(() => statusMsg.remove(), 1000);
        }, 5000);
    }
</script>
</body>
</html>
