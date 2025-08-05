<main style="padding: 30px; font-family: Arial, sans-serif;">

    <!-- Banner -->
    <!-- <section style="margin-bottom: 40px;">
        <img src="/DUAN5/image/ip15.png" 
             alt="Banner"
             style="width: 100%; border-radius: 10px;">
    </section> -->

    <!-- Danh sách sản phẩm -->


    
    <section>
     
        <div style="display: grid; grid-template-columns: repeat(4, 1fr); gap: 20px;">
            <?php foreach ($products as $product): ?>
                <div style="border: 1px solid #ddd; border-radius: 8px; padding: 10px; text-align: center;">
                    <img src="/DUAN5/image/<?= $product['img_product'] ?>" 
                         alt="<?= $product['name_product'] ?>" 
                         style="width: 100%; height: 200px; object-fit: cover; border-radius: 5px;">
                    <h4 style="margin: 10px 0;"><?= $product['name_product'] ?></h4>
                    <p style="color: gray; text-decoration: line-through;">
                        <?= number_format($product['price_product'], 0, ',', '.') ?>₫
                    </p>
                    <p style="color: #ff6a00; font-weight: bold;">
                        <?= number_format($product['price_sale_product'], 0, ',', '.') ?>₫
                    </p>
                    <a href="index.php?controller=home&action=productDetail&id=<?= $product['id_product'] ?>" 
                       style="display: inline-block; margin-top: 10px; background-color: #ff6a00; color: white; text-decoration: none; padding: 8px 15px; border-radius: 5px;">
                       Mua ngay
                    </a>
                </div>
            <?php endforeach; ?>
        </div>
    </section>

</main>

