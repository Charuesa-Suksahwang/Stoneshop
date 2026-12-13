<form method="GET" action="list.php" style="display:flex; gap:10px; margin-bottom: 20px;">
    <input type="text" name="search" placeholder="Find perfume..." 
           value="<?php echo isset($_GET['search']) ? htmlspecialchars($_GET['search']) : ''; ?>"
           style="padding: 10px; width: 300px; border: 1px solid #ddd; border-radius: 4px; outline: none;">
    <button type="submit" style="background-color: #ff85a2; color: white; border: none; padding: 10px 20px; border-radius: 4px; cursor: pointer; font-weight: bold;">Search</button>
    <?php if(isset($_GET['search']) && $_GET['search'] != ''): ?>
        <a href="list.php" style="background-color: #eee; color: #333; text-decoration: none; padding: 10px 20px; border-radius: 4px; font-weight: bold; display:inline-block;">Clear</a>
    <?php endif; ?>
</form>