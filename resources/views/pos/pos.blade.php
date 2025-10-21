@extends('layouts.app')

@section('content')
<div class="page-wrapper">
    <div class="content">
        <div class="page-header">
            <div class="page-title">
                <h4>POS - نظام المبيعات</h4>
                <h6>أضف المنتجات بواسطة الباركود</h6>
            </div>
        </div>

        <div class="card">
            <div class="card-body">

                <div class="orderid mb-3">
                    <h4>الفاتورة الحالية</h4>
                    <h5>Transaction ID : #{{ rand(10000,99999) }}</h5>
                </div>

                <div class="row">
                    <div class="col-lg-12 mb-3">
                        <label for="barcode-input" class="form-label">📷 امسح الباركود</label>
                        <input type="text" id="barcode-input" class="form-control" placeholder="Scan product barcode..." autofocus>
                    </div>
                </div>

                <div class="split-card"></div>

                <div class="card-body pt-0">
                    <div class="totalitem d-flex justify-content-between align-items-center">
                        <h4>قائمة المنتجات</h4>
                        <a href="javascript:void(0);" id="clear-all">مسح الكل</a>
                    </div>

                    <div class="product-table mt-3">
                        <div id="product-list"></div>
                    </div>

                    <div class="split-card my-3"></div>

                    <div class="setvalue">
                        <ul id="totals">
                            <li><h5>Subtotal</h5><h6 id="subtotal">0.00$</h6></li>
                            <li><h5>Tax (5%)</h5><h6 id="tax">0.00$</h6></li>
                            <li class="total-value"><h5>Total</h5><h6 id="total">0.00$</h6></li>
                        </ul>
                    </div>

                    <div class="btn-totallabel my-3">
                        <h5>Checkout</h5>
                        <h6 id="checkout-amount">0.00$</h6>
                    </div>

                    <div class="text-end mt-3">
                        <button id="complete-sale" class="btn btn-success">
                            <i class="fa fa-check me-2"></i> إتمام البيع وطباعته
                        </button>
                    </div>

                    {{-- div مخفي لطباعة الإيصال --}}
                    <div id="receipt" style="display:none;"></div>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {

    // منع أي form من الإرسال الافتراضي
    document.querySelectorAll('form').forEach(f => f.addEventListener('submit', e => e.preventDefault()));

    const barcodeInput = document.getElementById('barcode-input');
    const productList = document.getElementById('product-list');
    const subtotalEl = document.getElementById('subtotal');
    const taxEl = document.getElementById('tax');
    const totalEl = document.getElementById('total');
    const checkoutAmount = document.getElementById('checkout-amount');
    const clearAllBtn = document.getElementById('clear-all');
    const completeSaleBtn = document.getElementById('complete-sale');
    const receiptDiv = document.getElementById('receipt');

    let products = [];

    barcodeInput.addEventListener('keypress', function(e) {
        if(e.key === 'Enter'){
            e.preventDefault();
            const barcode = barcodeInput.value.trim();
            if(!barcode) return;

            fetch('/pos/add-product-by-barcode',{
                method:'POST',
                headers:{
                    'Content-Type':'application/json',
                    'X-CSRF-TOKEN':'{{ csrf_token() }}'
                },
                body:JSON.stringify({barcode})
            })
            .then(res=>res.json())
            .then(data=>{
                if(data.success){ addProduct(data.product); barcodeInput.value=''; }
                else alert('🚫 المنتج غير موجود');
            });
        }
    });

    function addProduct(product){
        const existing = products.find(p=>p.id===product.id);
        if(existing) existing.qty+=1;
        else products.push({...product, qty:1});
        renderProducts(); calculateTotals();
    }

    function renderProducts(){
        productList.innerHTML='';
        products.forEach(p=>{
            const ul=document.createElement('ul');
            ul.classList.add('product-lists');
            ul.innerHTML=`
                <li>
                    <div class="productimg">
                        <div class="productimgs"><img src="${p.image_url}" alt="${p.name}"></div>
                        <div class="productcontet">
                            <h4>${p.name}</h4>
                            <div class="productlinkset"><h5>${p.code}</h5></div>
                            <div class="increment-decrement">
                                <div class="input-groups">
                                    <input type="button" value="-" class="button-minus dec button" data-id="${p.id}">
                                    <input type="text" value="${p.qty}" class="quantity-field" readonly>
                                    <input type="button" value="+" class="button-plus inc button" data-id="${p.id}">
                                </div>
                            </div>
                        </div>
                    </div>
                </li>
                <li>${(p.price*p.qty).toFixed(2)}$</li>
                <li><a href="javascript:void(0);" class="delete-item" data-id="${p.id}"><img src="assets/img/icons/delete-2.svg" alt="delete"></a></li>
            `;
            productList.appendChild(ul);
        });
    }

   function calculateTotals(){
    const subtotal = products.reduce((acc,p)=>acc+(p.price*p.qty),0);
    
    // ✅ الضريبة شكلية فقط (ما تدخل بالحساب)
    const tax = 0; 
    
    // ✅ المجموع = فقط Subtotal
    const total = subtotal;

    subtotalEl.textContent = subtotal.toFixed(2)+'$';
    taxEl.textContent = tax.toFixed(2)+'$'; // يبقى منظر فقط
    totalEl.textContent = total.toFixed(2)+'$';
    checkoutAmount.textContent = total.toFixed(2)+'$';
}
    productList.addEventListener('click',function(e){
        const id=parseInt(e.target.dataset.id);
        if(e.target.closest('.button-plus')){ const p=products.find(x=>x.id===id); p.qty+=1; }
        if(e.target.closest('.button-minus')){ const p=products.find(x=>x.id===id); if(p.qty>1)p.qty-=1; }
        if(e.target.closest('.delete-item')){ products=products.filter(x=>x.id!==id); }
        renderProducts(); calculateTotals();
    });

    clearAllBtn.addEventListener('click',function(){ if(confirm('هل أنت متأكد من مسح جميع المنتجات؟')){ products=[]; renderProducts(); calculateTotals(); } });

    completeSaleBtn.addEventListener('click',function(){
        if(products.length===0){ alert('لا توجد منتجات لإتمام البيع'); return; }

        fetch('/pos/sales',{
            method:'POST',
            headers:{ 'Content-Type':'application/json','X-CSRF-TOKEN':'{{ csrf_token() }}' },
            body:JSON.stringify({ payment_method:'cash', items:products.map(p=>({product_id:p.id,quantity:p.qty,price:p.price})) })
        })
        .then(res=>res.json())
        .then(data=>{
            if(data.success){
                // حفظ المنتجات للفاتورة
                const soldProducts = [...products];
                products=[]; renderProducts(); calculateTotals();

                // محتوى الإيصال الحراري 80mm
                let receiptHTML='<div style="width:300px; font-family:monospace; text-align:center;">';
                receiptHTML+='<h3>متجرك</h3>';
                receiptHTML+='<p>رقم الفاتورة: '+data.sale_id+'</p>';
                receiptHTML+='<p>التاريخ: '+new Date().toLocaleString()+'</p>';
                receiptHTML+='<hr>';
                soldProducts.forEach(p=>{ receiptHTML+=`${p.name} x${p.qty} ${(p.price*p.qty).toFixed(2)}$<br>`; });
                const subtotal = soldProducts.reduce((acc,p)=>acc+(p.price*p.qty),0);
                const tax=subtotal*0.05;
                const total=subtotal+tax;
                receiptHTML+='<hr>';
                receiptHTML+=`Subtotal: ${subtotal.toFixed(2)}$<br>`;
                receiptHTML+=`Tax: ${tax.toFixed(2)}$<br>`;
                receiptHTML+=`Total: ${total.toFixed(2)}$<br>`;
                receiptHTML+='<hr>';
                receiptHTML+='<p>شكراً لزيارتك!</p></div>';

                receiptDiv.innerHTML=receiptHTML;
                const printWindow=window.open('','Print','height=500,width=300');
                printWindow.document.write(receiptDiv.innerHTML);
                printWindow.document.close();
                printWindow.focus();
                printWindow.print();
                printWindow.close();
            } else alert('❌ حدث خطأ أثناء البيع');
        });
    });
});
</script>
@endsection
