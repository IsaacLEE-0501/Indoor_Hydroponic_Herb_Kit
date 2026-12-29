        <?php
        $productForm = $formData ?? [];
        ob_start();
        ?>
        
        <div class="card shadow border-0 border-start border-5 border-primary mb-4">
            <div class="card-body">
                <h2 class="mb-1">Products</h2>
                <p class="text-muted mb-0">Manage and track all your products</p>
            </div>
        </div>
        <div class="card shadow-sm mb-4">
            <div class="card-body">
        
                <div class="row g-0 align-items-center mb-3">
                    <div class="col">
                        <h5 class="mb-0">
                            <i class="bi bi-pencil-square text-primary me-2"></i>
                            <?= isset($aproduct) ? 'Edit Product' : 'Product Form' ?>
                        </h5>
                        <small class="text-muted">Fill in the details of a product</small>
                    </div>
                    <div class="col-auto">
                        <span class="badge bg-primary">* Required fields</span>
                    </div>
                </div>
                
                <hr>
        
                <form action="<?= BASE_URL ?>productcontroller/<?= isset($aproduct) ? 'update' : 'save' ?>" method="post" class="needs-validation" novalidate>
                    <?php if (isset($aproduct)): ?>
                        <input type="hidden" name="original_product_num" value="<?= htmlspecialchars($aproduct['fld_product_num']) ?>">
                    <?php endif; ?>
                    <div class="row g-3">
                        <div class="col-md-3">
                            <label for="pid" class="form-label">Product ID <span class="text-danger" aria-hidden="true">*</span></label>
                            <input name="product_num" id="pid" type="text" class="form-control<?= !empty($formError) ? ' is-invalid' : '' ?>" placeholder="Enter Product ID" value="<?= htmlspecialchars($productForm['product_num'] ?? ($aproduct['fld_product_num'] ?? '')) ?>" required>
                            <div class="invalid-feedback"><?= htmlspecialchars($formError ?? 'Please enter the product ID.') ?></div>
                        </div>
                        <div class="col-md-3">
                            <label for="name" class="form-label">Name <span class="text-danger" aria-hidden="true">*</span></label>
                            <input name="product_name" id="name" type="text" class="form-control" placeholder="Enter Product Name" value="<?= htmlspecialchars($productForm['product_name'] ?? ($aproduct['fld_product_name'] ?? '')) ?>" required>
                            <div class="invalid-feedback">Please enter the product name.</div>
                        </div>
                        <div class="col-md-3">
                            <label for="price" class="form-label">Price <span class="text-danger" aria-hidden="true">*</span></label>
                            <input name="product_price" id="price" type="number" class="form-control" placeholder="Enter Price" value="<?= htmlspecialchars($productForm['product_price'] ?? ($aproduct['fld_product_price'] ?? '')) ?>" required min="0" step="0.01">
                            <div class="invalid-feedback">Please enter a valid price (0 or more).</div>
                        </div>
                        <div class="col-md-3">
                            <label for="brand" class="form-label">Brand <span class="text-danger" aria-hidden="true">*</span></label>
                            <?php
                            $brands = ['Cervelo', 'Geometric', 'Tecc', 'Nosh'];
                            $selectedBrand = $productForm['product_brand'] ?? ($aproduct['fld_product_brand'] ?? '');
                            ?>
                            <select name="product_brand" id="brand" class="form-select" required>
                                <option value="">Select Brand</option>
                                <?php foreach ($brands as $brand): ?>
                                    <option value="<?= htmlspecialchars($brand) ?>" <?= $selectedBrand === $brand ? 'selected' : '' ?>><?= htmlspecialchars($brand) ?></option>
                                <?php endforeach; ?>
                            </select>
                            <div class="invalid-feedback">Please select a brand.</div>
                        </div>
        
                        <div class="col-md-3">
                            <label for="product_category" class="form-label">Category <span class="text-danger" aria-hidden="true">*</span></label>
                            <?php
                            $categories = ['Hydroponic Kits', 'Fertilizer & Nutrients', 'Seedling Pots & Trays', 'Seeds & Pods', 'Accessories & Tools'];
                            $selectedCategory = $productForm['product_category'] ?? ($aproduct['fld_product_category'] ?? '');
                            ?>
                            <select name="product_category" id="product_category" class="form-select" required>
                                <option value="">Select Category</option>
                                <?php foreach ($categories as $category): ?>
                                    <option value="<?= htmlspecialchars($category) ?>" <?= $selectedCategory === $category ? 'selected' : '' ?>><?= htmlspecialchars($category) ?></option>
                                <?php endforeach; ?>
                            </select>
                            <div class="invalid-feedback">Please select a category.</div>
                        </div>

                        <div class="col-md-3">
                            <label for="product_pack_size" class="form-label">Pack Size <span class="text-danger" aria-hidden="true">*</span></label>
                            <?php
                            $packSizes = [
                                1 => 'Single Unit',
                                5 => 'Pack of 5',
                                10 => 'Pack of 10',
                                20 => 'Pack of 20',
                                250 => '250ml',
                                500 => '500ml',
                                1000 => '1 Liter',
                                30 => 'Starter Bundle'
                            ];
                            $selectedPackSize = (string) ($productForm['product_pack_size'] ?? ($aproduct['fld_product_pack_size'] ?? ''));
                            ?>
                            <select name="product_pack_size" id="product_pack_size" class="form-select" required>
                                <option value="">Select Pack Size</option>
                                <?php foreach ($packSizes as $packSizeValue => $packSizeLabel): ?>
                                    <option value="<?= $packSizeValue ?>" <?= $selectedPackSize === (string) $packSizeValue ? 'selected' : '' ?>><?= htmlspecialchars($packSizeLabel) ?></option>
                                <?php endforeach; ?>
                            </select>
                            <div class="invalid-feedback">Please select a pack size.</div>
                        </div>
                        
                        <div class="col-md-3">
                            <label for="quantity" class="form-label">Quantity <span class="text-danger" aria-hidden="true">*</span></label>
                            <input name="product_quantity" id="quantity" type="number" class="form-control" placeholder="Enter Quantity" value="<?= htmlspecialchars($productForm['product_quantity'] ?? ($aproduct['fld_product_quantity'] ?? '')) ?>" required min="0">
                            <div class="invalid-feedback">Please enter a quantity (0 or more).</div>
                        </div>
                        <div class="col-md-3">
                            <label for="product_image" class="form-label">Image</label>
                            <input name="product_image" id="product_image" type="text" class="form-control" placeholder="Enter image filename" value="<?= htmlspecialchars($productForm['product_image'] ?? ($aproduct['fld_product_image'] ?? '')) ?>">
                        </div>
                    </div>
                    
                    <hr class="mt-4 mb-3">
                    
                    <div>
                        <button type="submit" name="<?= isset($aproduct) ? 'update' : 'create' ?>" class="btn btn-primary">
                            <i class="bi bi-save me-1"></i><?= isset($aproduct) ? 'Update' : 'Create' ?>
                        </button>
                        <button type="reset" class="btn btn-secondary">
                            <i class="bi bi-arrow-counterclockwise me-1"></i>Clear
                        </button>
                    </div>
                </form>
            </div>
        </div> 
        <div class="card shadow-sm">
        <div class="card-body">
    
            <div class="row align-items-center mb-3">
                <div class="col">
                    <h5 class="mb-0">
                        <i class="bi bi-table text-primary me-2"></i>
                        Product List
                    </h5>
                    <small class="text-muted">View and manage all products in the inventory</small>
                </div>
                <div class="col-auto">
                    <span class="badge bg-success">Total: <?= count($products) ?> items</span>
                </div>
            </div>
    
            <hr>
    
            <div class="table-responsive">
                <table class="table table-striped table-hover">
                    <thead class="table-dark">
                        <tr>
                            <th>Product ID</th>
                            <th>Name</th>
                            <th>Price</th>
                            <th>Brand</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                          <?php if (!empty($products)): ?>
      <?php foreach ($products as $product): ?>
          <tr>
              <td><?php echo htmlspecialchars($product['fld_product_num']); ?></td>
              <td><?php echo htmlspecialchars($product['fld_product_name']); ?></td>
              <td>$<?php echo number_format((float)$product['fld_product_price'], 2); ?></td>
              <td><?php echo htmlspecialchars($product['fld_product_brand']); ?></td>
              <td>
                  <a href="<?= BASE_URL ?>productcontroller/edit/<?= rawurlencode($product['fld_product_num']) ?>" class="btn btn-sm btn-warning">
                      <i class="bi bi-pencil"></i>
                  </a>
                  <button type="button" class="btn btn-sm btn-info text-white" title="View product image"
                          data-bs-toggle="modal" data-bs-target="#imageModal"
                          data-image="<?= htmlspecialchars($product['fld_product_image'] ?? '', ENT_QUOTES, 'UTF-8') ?>"
                          data-product="<?= htmlspecialchars($product['fld_product_num'] . ' - ' . $product['fld_product_name'], ENT_QUOTES, 'UTF-8') ?>">
                      <i class="bi bi-image"></i>
                  </button>
                  <a href="<?= BASE_URL ?>productcontroller/delete/<?= rawurlencode($product['fld_product_num']) ?>" class="btn btn-sm btn-danger" onclick="return confirm('Are you sure to delete?');">
                      <i class="bi bi-trash"></i>
                  </a>
              </td>
          </tr>
      <?php endforeach; ?>
  <?php else: ?>
      <tr>
          <td colspan="5" class="text-center">No products found</td>
      </tr>
  <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
        <div class="modal fade" id="imageModal" tabindex="-1" aria-labelledby="imageModalLabel" aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered modal-lg"><div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="imageModalLabel">Product Image</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body text-center">
                    <img id="modalImage" src="" alt="Product image" class="img-fluid rounded" style="max-height: 70vh;">
                    <p id="modalNoImage" class="text-muted d-none mt-3">No image available for this product.</p>
                </div>
                <div class="modal-footer"><button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button></div>
            </div></div>
        </div>
        <?php if (!empty($flash)): ?>
        <div class="toast-container position-fixed bottom-0 end-0 p-3">
            <div id="productToast" class="toast align-items-center text-bg-<?= htmlspecialchars($flash['context']) ?> border-0" role="alert" aria-live="assertive" aria-atomic="true">
                <div class="d-flex"><div class="toast-body"><i class="bi bi-check-circle-fill me-2"></i><?= htmlspecialchars($flash['message']) ?></div>
                    <button type="button" class="btn-close btn-close-white me-2 m-auto" data-bs-dismiss="toast" aria-label="Close"></button>
                </div>
            </div>
        </div>
        <?php endif; ?>
        <script>
        document.addEventListener('DOMContentLoaded', function () {
            const imageModal = document.getElementById('imageModal');
            if (imageModal) imageModal.addEventListener('show.bs.modal', function (event) {
                const button = event.relatedTarget;
                const imageFile = button.getAttribute('data-image');
                document.getElementById('imageModalLabel').textContent = button.getAttribute('data-product') || 'Product Image';
                const image = document.getElementById('modalImage');
                const noImage = document.getElementById('modalNoImage');
                if (imageFile && imageFile.trim() !== '') {
                    image.src = <?= json_encode(rtrim(BASE_URL, '/') . '/images/') ?> + encodeURIComponent(imageFile);
                    image.classList.remove('d-none');
                    noImage.classList.add('d-none');
                } else {
                    image.src = '';
                    image.classList.add('d-none');
                    noImage.classList.remove('d-none');
                }
            });
            const toastEl = document.getElementById('productToast');
            if (toastEl) new bootstrap.Toast(toastEl, {autohide: true, delay: 4000}).show();
        });
        </script>
        <?php
        $content = ob_get_clean();
        require_once 'layout.php';
        ?>
