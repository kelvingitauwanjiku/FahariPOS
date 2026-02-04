<template>
  <div>
    <form @submit.prevent="submitForm" enctype="multipart/form-data">

      <!-- Purchase Details -->
      <h5 class="mb-3 text-primary border-bottom pb-2">Purchase Details</h5>
      <div class="row mb-3">
        <!-- Supplier -->
        <div class="col-md-4">
          <label class="form-label">Supplier <span class="text-danger">*</span></label>
          <select v-model="purchase.supplier_id" class="form-select" required>
            <option value="">Select Supplier</option>
            <option v-for="supplier in suppliers" :key="supplier.id" :value="supplier.id">
              {{ supplier.company_name || supplier.name }}
            </option>
          </select>
        </div>

        <!-- Warehouse -->
        <div class="col-md-4">
          <label class="form-label">Warehouse <span class="text-danger">*</span></label>
          <select v-model="purchase.warehouse_id" class="form-select" required>
            <option value="">Select Warehouse</option>
            <option v-for="warehouse in warehouses" :key="warehouse.id" :value="warehouse.id">
              {{ warehouse.name }}
            </option>
          </select>
        </div>

        <!-- Purchase Date -->
        <div class="col-md-4">
          <label class="form-label">Purchase Date <span class="text-danger">*</span></label>
          <input type="date" v-model="purchase.purchase_date" class="form-control" required />
        </div>
      </div>

      <!-- Currency & Exchange -->
      <div class="row mb-4">
        <div class="col-md-4">
          <label class="form-label">Currency</label>
          <select v-model="purchase.currency_id" class="form-select">
            <option value="">Default</option>
            <option v-for="currency in currencies" :key="currency.id" :value="currency.id">
              {{ currency.code }} - {{ currency.name }}
            </option>
          </select>
        </div>
        <div class="col-md-4">
          <label class="form-label">Exchange Rate</label>
          <input type="number" v-model.number="purchase.exchange_rate" class="form-control" step="0.0001" min="0.0001" />
        </div>
        <div class="col-md-4">
          <label class="form-label">Attachment</label>
          <input type="file" @change="handleAttachment" class="form-control" accept=".pdf,.jpg,.png" />
        </div>
      </div>

      <!-- Purchase Items -->
      <h5 class="mb-3 text-primary border-bottom pb-2">Purchase Items</h5>
      <div class="table-responsive mb-4">
        <table class="table table-bordered">
          <thead>
            <tr>
              <th>Product</th>
              <th>Quantity</th>
              <th>Unit Price</th>
              <th>Discount</th>
              <th>Tax</th>
              <th class="text-end">Subtotal</th>
              <th>Action</th>
            </tr>
          </thead>
          <tbody>
            <tr v-for="(item, index) in purchase.items" :key="index">
              <td>
                <select v-model="item.product_id" @change="updateCost(item)" class="form-select" required>
                  <option value="">Select Product</option>
                  <option v-for="product in products" :key="product.id" :value="product.id"
                          :data-cost="product.cost">
                    {{ product.name }} ({{ product.sku }})
                  </option>
                </select>
              </td>
              <td><input type="number" v-model.number="item.quantity" min="0.01" step="0.01" class="form-control" /></td>
              <td><input type="number" v-model.number="item.unit_price" min="0" step="0.01" class="form-control" /></td>
              <td><input type="number" v-model.number="item.discount" min="0" step="0.01" class="form-control" /></td>
              <td><input type="number" v-model.number="item.tax_amount" min="0" step="0.01" class="form-control" /></td>
              <td class="text-end">{{ itemSubtotal(item).toFixed(2) }}</td>
              <td>
                <button type="button" class="btn btn-danger btn-sm" @click="removeItem(index)">
                  <i class="bx bx-trash"></i>
                </button>
              </td>
            </tr>
          </tbody>
          <tfoot>
            <tr>
              <td colspan="5" class="text-end bg-light">Delivery Cost:</td>
              <td colspan="2"><input type="number" v-model.number="purchase.delivery_cost" min="0" step="0.01" class="form-control text-end" /></td>
            </tr>
            <tr>
              <td colspan="5" class="text-end bg-light"><strong>Total Amount:</strong></td>
              <td class="text-end bg-light"><strong>{{ grandTotal.toFixed(2) }}</strong></td>
              <td><button type="button" class="btn btn-primary btn-sm" @click="addItem"><i class="bx bx-plus"></i> Add</button></td>
            </tr>
          </tfoot>
        </table>
      </div>

      <!-- Payments -->
      <h5 class="mb-3 text-primary border-bottom pb-2">Payments</h5>
      <div class="table-responsive mb-4">
        <table class="table table-bordered">
          <thead>
            <tr>
              <th>Date</th>
              <th>Method</th>
              <th>Amount</th>
              <th>Action</th>
            </tr>
          </thead>
          <tbody>
            <tr v-for="(payment, index) in purchase.payments" :key="index">
              <td><input type="date" v-model="payment.date" class="form-control" /></td>
              <td>
                <select v-model="payment.payment_method_id" class="form-select" required>
                  <option value="">Select Method</option>
                  <option v-for="method in paymentMethods" :key="method.id" :value="method.id">{{ method.name }}</option>
                </select>
              </td>
              <td><input type="number" v-model.number="payment.amount" min="0" step="0.01" class="form-control" /></td>
              <td>
                <button type="button" class="btn btn-danger btn-sm" @click="removePayment(index)">
                  <i class="bx bx-trash"></i>
                </button>
              </td>
            </tr>
          </tbody>
          <tfoot>
            <tr>
              <td colspan="2" class="text-end bg-light"><strong>Total Paid:</strong></td>
              <td colspan="2" class="bg-light"><strong>{{ totalPaid.toFixed(2) }}</strong></td>
            </tr>
            <tr>
              <td colspan="2" class="text-end bg-light"><strong>Balance Due:</strong></td>
              <td colspan="2" class="bg-light"><strong>{{ balanceDue.toFixed(2) }}</strong></td>
            </tr>
          </tfoot>
        </table>
        <button type="button" class="btn btn-info btn-sm mb-3" @click="addPayment"><i class="bx bx-plus"></i> Add Payment</button>
      </div>

      <div class="text-end">
        <button type="submit" class="btn btn-success px-4">Save Purchase</button>
      </div>

    </form>
  </div>
</template>

<script>
export default {
  props: ['suppliers', 'warehouses', 'products', 'currencies', 'paymentMethods'],
  data() {
    return {
      purchase: {
        supplier_id: null,
        warehouse_id: null,
        purchase_date: new Date().toISOString().split('T')[0],
        currency_id: null,
        exchange_rate: 1,
        delivery_cost: 0,
        attachment: null,
        items: [
          { product_id: null, quantity: 1, unit_price: 0, discount: 0, tax_amount: 0 }
        ],
        payments: [
          { date: new Date().toISOString().split('T')[0], payment_method_id: null, amount: 0 }
        ],
      }
    }
  },
  computed: {
    grandTotal() {
      return this.purchase.items.reduce((sum, item) => sum + this.itemSubtotal(item), 0) + Number(this.purchase.delivery_cost);
    },
    totalPaid() {
      return this.purchase.payments.reduce((sum, p) => sum + Number(p.amount), 0);
    },
    balanceDue() {
      return this.grandTotal - this.totalPaid;
    }
  },
  methods: {
    itemSubtotal(item) {
      return Number(item.quantity) * Number(item.unit_price) - Number(item.discount) + Number(item.tax_amount);
    },
    addItem() {
      this.purchase.items.push({ product_id: null, quantity: 1, unit_price: 0, discount: 0, tax_amount: 0 });
    },
    removeItem(index) {
      if(this.purchase.items.length > 1) this.purchase.items.splice(index, 1);
    },
    addPayment() {
      this.purchase.payments.push({ date: new Date().toISOString().split('T')[0], payment_method_id: null, amount: 0 });
    },
    removePayment(index) {
      if(this.purchase.payments.length > 1) this.purchase.payments.splice(index, 1);
    },
    updateCost(item) {
      const product = this.products.find(p => p.id == item.product_id);
      if(product) item.unit_price = Number(product.cost);
    },
    handleAttachment(event) {
      this.purchase.attachment = event.target.files[0];
    },
    submitForm() {
      const formData = new FormData();
      for(const key in this.purchase) {
        if(key === 'items' || key === 'payments') {
          formData.append(key, JSON.stringify(this.purchase[key]));
        } else if(key === 'attachment' && this.purchase.attachment) {
          formData.append('attachment', this.purchase.attachment);
        } else {
          formData.append(key, this.purchase[key]);
        }
      }

      fetch('{{ route("purchases.store") }}', {
        method: 'POST',
        headers: { 'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content },
        body: formData
      }).then(res => res.json()).then(data => {
        console.log(data);
        alert('Purchase saved successfully!');
        window.location.href = '{{ route("purchases.index") }}';
      }).catch(err => console.error(err));
    }
  }
}
</script>
