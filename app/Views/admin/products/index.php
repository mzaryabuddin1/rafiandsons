<?= $this->extend('admin/layout') ?>
<?= $this->section('content') ?>
<div class="row wrapper border-bottom white-bg page-heading" style="margin:-15px -15px 20px;padding:15px;">
    <div class="col-lg-8"><h2>Products</h2></div>
    <div class="col-lg-4 text-right"><?php if (!empty($canCreate)): ?><a href="<?= admin_url('products/create') ?>" class="btn btn-primary"><i class="fa fa-plus"></i> Add Product</a><?php endif; ?></div>
</div>
<div class="ibox"><div class="ibox-title"><h5>Filters</h5></div>
<div class="ibox-content">
<div class="row" id="product-filters">
  <div class="col-lg-3 col-sm-6 form-group"><label>Category</label><select class="form-control form-control-sm" data-filter="category_id"><option value="">All categories</option><?php foreach ($categories as $c): ?><option value="<?= (int) $c['id'] ?>"><?= esc($c['label']) ?></option><?php endforeach; ?></select></div>
  <div class="col-lg-3 col-sm-6 form-group"><label>Vendor</label><select class="form-control form-control-sm" data-filter="vendor_id"><option value="">All vendors</option><option value="none">Own / No vendor</option><?php foreach ($vendors as $v): ?><option value="<?= (int) $v['id'] ?>"><?= esc($v['business_name']) ?></option><?php endforeach; ?></select></div>
  <div class="col-lg-3 col-sm-6 form-group"><label>Payment</label><select class="form-control form-control-sm" data-filter="payment"><option value="">All</option><option value="cash">Cash only</option><option value="installment">Installment only</option><option value="both">Cash + Installment</option></select></div>
  <div class="col-lg-3 col-sm-6 form-group"><label>Stock</label><select class="form-control form-control-sm" data-filter="stock_status"><option value="">All</option><option value="in_stock">In Stock</option><option value="out_of_stock">Out of Stock</option></select></div>
  <div class="col-lg-3 col-sm-6 form-group"><label>Status</label><select class="form-control form-control-sm" data-filter="status"><option value="">All</option><option value="1">Active</option><option value="0">Inactive</option></select></div>
  <div class="col-lg-3 col-sm-6 form-group"><label>Offer</label><select class="form-control form-control-sm" data-filter="offer"><option value="">All</option><option value="1">On offer</option><option value="0">No offer</option></select></div>
  <div class="col-lg-2 col-sm-6 form-group"><label>Min Price</label><input type="number" min="0" class="form-control form-control-sm" data-filter="min_price"></div>
  <div class="col-lg-2 col-sm-6 form-group"><label>Max Price</label><input type="number" min="0" class="form-control form-control-sm" data-filter="max_price"></div>
  <div class="col-lg-2 col-sm-12 form-group"><label class="d-block">&nbsp;</label><button type="button" class="btn btn-sm btn-white" id="btn-clear-filters"><i class="fa fa-times"></i> Clear filters</button></div>
</div>
</div></div>
<div class="ibox"><div class="ibox-title"><h5>Product List</h5><div class="ibox-tools">
<div class="btn-group m-r-sm">
  <button type="button" class="btn btn-sm btn-primary" id="btn-view-active">Active</button>
  <button type="button" class="btn btn-sm btn-white" id="btn-view-archived">Archived</button>
</div>
<input type="text" id="search" class="form-control form-control-sm" placeholder="Search..." style="width:220px;display:inline-block;margin-right:8px;">
<button type="button" class="btn btn-sm btn-white" id="btn-export-csv"><i class="fa fa-download"></i> Export CSV</button>
</div></div>
<div class="ibox-content"><div class="table-responsive"><table class="table table-striped table-bordered" id="data-table"><thead><tr><th>ID</th><th>Image</th><th>Name</th><th>SKU</th><th>Category</th><th>Vendor</th><th>Price</th><th>Payment</th><th>Stock</th><th>Status</th><th width="140">Actions</th></tr></thead><tbody></tbody></table></div>
<div class="row admin-table-footer">
  <div class="col-sm-6"><div class="admin-table-info text-muted" id="table-info"></div></div>
  <div class="col-sm-6 text-right"><div class="admin-table-pager" id="table-pager"></div></div>
</div>
</div></div>
<?= $this->endSection() ?>
<?= $this->section('scripts') ?>
<script>
var canUpdate=<?= !empty($canUpdate)?'true':'false' ?>, canDelete=<?= !empty($canDelete)?'true':'false' ?>;
var showArchived = false;

function paymentLabel(r){
    var cash=parseInt(r.cash_available,10)===1;
    var inst=parseInt(r.installment_available,10)===1;
    if(cash && inst) return 'Cash + Installment';
    if(cash) return 'Cash only';
    if(inst) return 'Installment only';
    return '-';
}

function setArchivedView(archived) {
    showArchived = !!archived;
    $('#btn-view-active').toggleClass('btn-primary', !showArchived).toggleClass('btn-white', showArchived);
    $('#btn-view-archived').toggleClass('btn-primary', showArchived).toggleClass('btn-white', !showArchived);
    table.load(true);
}

var table = AdminApp.createDataTable({
    url: ADMIN_BASE + '/api/products',
    $tbody: $('#data-table tbody'),
    $pager: $('#table-pager'),
    $info: $('#table-info'),
    $search: $('#search'),
    emptyCols: 11,
    emptyText: function () { return showArchived ? 'No archived products' : 'No products found'; },
    filters: function () {
        var params = { archived: showArchived ? 1 : 0 };
        $('#product-filters [data-filter]').each(function () {
            if (this.value !== '') params[$(this).data('filter')] = this.value;
        });
        return params;
    },
    renderRow: function (r) {
        var a = '';
        if (!showArchived && canUpdate) a += '<a href="' + ADMIN_BASE + '/products/' + r.id + '/edit" class="btn btn-xs btn-primary" title="Edit"><i class="fa fa-pencil"></i></a> ';
        if (canDelete) {
            if (showArchived) a += '<button class="btn btn-xs btn-success btn-restore" data-id="' + r.id + '" title="Restore"><i class="fa fa-undo"></i></button>';
            else a += '<button class="btn btn-xs btn-warning btn-archive" data-id="' + r.id + '" title="Archive"><i class="fa fa-archive"></i></button>';
        }
        var price = r.price;
        if (r.compare_price && parseFloat(r.compare_price) > parseFloat(r.price)) {
            price = '<s class="text-muted">' + r.compare_price + '</s> ' + r.price;
        }
        var thumb = '-';
        try {
            var imgs = typeof r.images === 'string' ? JSON.parse(r.images || '[]') : (r.images || []);
            if (imgs && imgs.length && imgs[0]) {
                thumb = '<img src="' + BASE_URL + imgs[0] + '" alt="" style="height:40px;width:40px;object-fit:cover;border-radius:4px;">';
            }
        } catch (e) {}
        return '<tr><td>' + r.id + '</td><td>' + thumb + '</td><td>' + r.name + '</td><td>' + (r.sku || '') + '</td><td>' + (r.category_name || '-') + '</td><td>' + (r.vendor_name || '-') + '</td><td>' + price + '</td><td>' + paymentLabel(r) + '</td><td>' + r.stock_status + '</td><td>' + (r.status == 1 ? 'Active' : 'Inactive') + '</td><td>' + a + '</td></tr>';
    }
});
var filterTimer = null;
$('#product-filters [data-filter]').on('change input', function () {
    clearTimeout(filterTimer);
    filterTimer = setTimeout(function () { table.load(true); }, 350);
});
$('#btn-clear-filters').on('click', function () {
    $('#product-filters [data-filter]').val('');
    $('#search').val('');
    table.load(true);
});
$('#btn-export-csv').on('click', function () { table.exportCsv(); });
$('#btn-view-active').on('click', function () { setArchivedView(false); });
$('#btn-view-archived').on('click', function () { setArchivedView(true); });
$(document).on('click','.btn-archive',function(){var id=$(this).data('id');AdminApp.confirmArchive(function(){AdminApp.request(ADMIN_BASE+'/api/products/'+id+'/delete','POST').done(function(res){AdminApp.toast('success',res.message);table.load(true);});});});
$(document).on('click','.btn-restore',function(){var id=$(this).data('id');AdminApp.confirmRestore(function(){AdminApp.request(ADMIN_BASE+'/api/products/'+id+'/restore','POST').done(function(res){AdminApp.toast('success',res.message);table.load(true);});});});
table.load(true);
</script>
<?= $this->endSection() ?>
