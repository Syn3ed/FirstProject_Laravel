 <div class="products">
     <?php
if ($products && is_array($products)) {
    foreach ($products as $product) {
?>
     <div class="product-card">
         <img src="<?php echo htmlspecialchars($product['url_image']); ?>" alt="<?php echo htmlspecialchars($product['title']); ?>" class="product-image">

         <div class="product-title">
             <?php echo htmlspecialchars($product['title']); ?>
         </div>

         <div class="product-price">
             <?php echo number_format($product['price'], 2); ?> тугриков
         </div>

         <div class="category">
             Категория: <?php echo htmlspecialchars($product['category']['name']); ?>
         </div>

         <div class="rating">
             <?php echo htmlspecialchars($product['rate']); ?>
             (<?php echo htmlspecialchars($product['count']); ?> отзывов)
         </div>
         
     </div>
     <?php
    }
}  ?>
 </div>
