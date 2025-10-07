
const form = document.getElementById('orderForm');
if(form){
  form.addEventListener('submit', async (e)=>{
    e.preventDefault();
    const fd = new FormData(form);
  
    const res = await fetch('../srv/createOrder.php', { method: 'POST', body: fd });
    const text = await res.text();
    document.getElementById('result').textContent = 'Server response: ' + text;
  });
}

const viewForm = document.getElementById('viewForm');
if(viewForm){
  viewForm.addEventListener('submit', async (e)=>{
    e.preventDefault();
    const fd = new FormData(viewForm);
    const res = await fetch('../srv/getOrder.php', { method: 'POST', body: fd });
    if(res.ok){
      const text = await res.text();
      try {
        const obj = JSON.parse(text);
        document.getElementById('orderResult').textContent = JSON.stringify(obj, null, 2);
      } catch(e){
        document.getElementById('orderResult').textContent = text;
      }
    } else {
      document.getElementById('orderResult').textContent = 'Order not found';
    }
  });
}
