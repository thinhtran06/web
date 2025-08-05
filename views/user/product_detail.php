<main style="padding: 30px; font-family: Arial, sans-serif; max-width: 1000px; margin: auto;">

    <!-- Thông tin sản phẩm -->
    <section style="display: flex; gap: 40px; margin-bottom: 40px;">
        <!-- Ảnh sản phẩm -->
        <img src="image/<?= htmlspecialchars($product['img_product']) ?>" 
             alt="<?= htmlspecialchars($product['name_product']) ?>" 
             style="width: 400px; height: auto; border-radius: 8px; border: 1px solid #ccc;">
        
        <!-- Phần thông tin và biến thể -->
        <div style="flex: 1;">
            <h2 style="margin-bottom: 10px;"><?= htmlspecialchars($product['name_product']) ?></h2>
            <p><strong>Giá gốc:</strong> <span style="text-decoration: line-through;"><?= number_format($product['price_product'], 0, ',', '.') ?>₫</span></p>
            <p><strong>Giá khuyến mãi:</strong> <span style="color: red; font-size: 20px; font-weight: bold;"><?= number_format($product['price_sale_product'], 0, ',', '.') ?>₫</span></p>

            <!-- Biến thể sản phẩm -->
            <?php if (!empty($variants)): ?>
                <!-- Nút chọn dung lượng -->
                <div style="margin-top: 20px;">
                    <strong>Dung lượng:</strong><br>
                    <?php
                    $capacities = array_unique(array_column($variants, 'name_variant'));
                    foreach ($capacities as $capacity): ?>
                        <button onclick="selectCapacity('<?= htmlspecialchars($capacity) ?>')"
                                class="btn-variant"
                                id="btn-capacity-<?= htmlspecialchars($capacity) ?>">
                            <?= htmlspecialchars($capacity) ?>
                        </button>
                    <?php endforeach; ?>
                </div>

                <!-- Nút chọn màu sắc -->
                <div style="margin-top: 15px;">
                    <strong>Màu sắc:</strong><br>
                    <?php
                    $colors = array_unique(array_column($variants, 'color_variant'));
                    foreach ($colors as $color): ?>
                        <button onclick="selectColor('<?= htmlspecialchars($color) ?>')"
                                class="btn-variant"
                                id="btn-color-<?= htmlspecialchars($color) ?>">
                            <?= htmlspecialchars($color) ?>
                        </button>
                    <?php endforeach; ?>
                </div>

                <!-- Hiển thị giá biến thể -->
                <div id="variant-price" style="font-weight: bold; margin-top: 20px;"></div>
            <?php else: ?>
                <p>Không có biến thể cho sản phẩm này.</p>
            <?php endif; ?>

            <!-- Nút mua ngay -->
            <a href="product_detail.php?id=<?= $product['id_product'] ?>" style="display: inline-block; margin-top: 25px;">
                <button style="padding: 12px 30px; background-color: #ff6b6b; border: none; color: white; font-size: 16px; border-radius: 6px; cursor: pointer; transition: 0.3s;">
                    Mua ngay
                </button>
            </a>
        </div>
    </section>
</main>

<style>
    .btn-variant {
        padding: 10px 20px;
        margin: 6px 6px 6px 0;
        border: 1px solid #999;
        border-radius: 6px;
        background-color: #f8f8f8;
        cursor: pointer;
        transition: all 0.3s;
    }

    .btn-variant:hover {
        background-color: #e2e6ea;
    }

    .btn-variant.active {
        background-color: #007bff;
        color: #fff;
        border-color: #007bff;
    }
</style>

<script>
    const variants = <?= json_encode($variants, JSON_UNESCAPED_UNICODE) ?>;

    let selectedCapacity = '';
    let selectedColor = '';

    function selectCapacity(capacity) {
        selectedCapacity = capacity;
        highlightButton('capacity', capacity);
        updateVariantPrice();
    }

    function selectColor(color) {
        selectedColor = color;
        highlightButton('color', color);
        updateVariantPrice();
    }

    function highlightButton(type, value) {
        document.querySelectorAll(`[id^="btn-${type}-"]`).forEach(btn => {
            btn.classList.remove('active');
        });

        const selectedBtn = document.getElementById(`btn-${type}-${value}`);
        if (selectedBtn) {
            selectedBtn.classList.add('active');
        }
    }

    function updateVariantPrice() {
        const priceBox = document.getElementById('variant-price');

        const match = variants.find(v =>
            v.name_variant === selectedCapacity &&
            v.color_variant === selectedColor
        );

        if (match) {
            priceBox.innerText = `Giá biến thể: ${Number(match.price_variant).toLocaleString()}₫ (Kho: ${match.stock})`;
        } else {
            priceBox.innerText = 'Vui lòng chọn đủ dung lượng và màu sắc để xem giá.';
        }
    }
</script>
