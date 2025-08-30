
<?php $title="إتمام الشراء"; include 'includes/header.php'; ?>
<div class="section">
  <h2>الدفع الآمن (تجريبي)</h2>
  <p style="color:var(--muted)">نموذج بسيط لحفظ طلبك محليًا — بدون دفع حقيقي. يمكنك دمج بوابة دفع لاحقًا.</p>
  <form method="post" action="thankyou.php" class="card p">
    <div class="form-row">
      <div><label>الاسم الكامل</label><input name="name" required/></div>
      <div><label>البريد الإلكتروني</label><input name="email" type="email" required/></div>
    </div>
    <div class="form-row">
      <div><label>الدولة</label><input name="country" required/></div>
      <div><label>الهاتف</label><input name="phone"/></div>
    </div>
    <div><label>ملاحظات</label><textarea name="notes" rows="4" placeholder="أي تفاصيل إضافية..."></textarea></div>
    <div style="display:flex; gap:10px; margin-top:12px; justify-content: flex-end;">
      <a href="cart.php" class="btn ghost">رجوع للسلة</a>
      <button class="btn secondary">تأكيد الطلب</button>
    </div>
  </form>
</div>
<?php include 'includes/footer.php'; ?>
