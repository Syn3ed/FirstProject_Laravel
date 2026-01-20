 <div class="products">
     <?php
if ($products && is_array($products)) {
    foreach ($products as $product) {
?>
     <div class="product-card">
         <img src="<?php echo htmlspecialchars($product['image']); ?>" alt="<?php echo htmlspecialchars($product['title']); ?>" class="product-image">

         <div class="product-title">
             <?php echo htmlspecialchars($product['title']); ?>
         </div>

         <div class="product-price">
             <?php echo number_format($product['price'], 2); ?> тугриков
         </div>

         <div class="category">
             Категория: <?php echo htmlspecialchars($product['category']); ?>
         </div>

         <div class="rating">
             <?php echo htmlspecialchars($product['rating']['rate']); ?>
             (<?php echo htmlspecialchars($product['rating']['count']); ?> отзывов)
         </div>
         
     </div>
     <?php
    }
}  ?>
 </div>
