<div>
    <h1>Edit Item</h1>

    <div>
        <form method="post">
            <div>
                <label for="">Nama</label>
                <input type="text" name="item_name" id="" value="<?= htmlspecialchars($item['name']) ?>">
            </div>
            <div>
                <label for="">Kategori</label>
                <select name="category_id" id="">
                    <?php while ($c = $categories->fetch_assoc()): ?>
                        <option value="<?= $c['id'] ?>" 
                            <?= ($c['id'] == $item['category_id']) ? 'selected' : '' ?>>
                            <?= $c['name'] ?>
                        </option>
                    <?php endwhile; ?>
                </select>
            </div>
            <div>
                <label for="">Harga</label>
                <input type="text" name="price" id="" value="<?= htmlspecialchars($item['price']) ?>">
            </div>
            <div>
                <label for="">Stok</label>
                <input type="text" name="stock" id="" value="<?= htmlspecialchars($item['stock']) ?>">
            </div>
            <button type="submit" name="update">Update</button>
            <a href="index.php">kembali</a>
        </form>
    </div>
</div>