(function(){
  const destination=window.KriyashSite?.email||'rajensmith@gmail.com';
  function clearError(field){const error=field.parentElement.querySelector('.error');if(error)error.textContent='';field.removeAttribute('aria-invalid')}
  function validate(form){
    let valid=true;
    form.querySelectorAll('[required]').forEach(field=>{
      let message='';
      if(!field.value.trim())message='Please complete this field.';
      else if(field.name==='name'&&field.value.trim().length<2)message='Please enter your name.';
      else if(field.name==='phone'&&field.value.replace(/\D/g,'').length<10)message='Enter a valid phone number.';
      else if(field.name==='message'&&field.value.trim().length<10)message='Please add a little more detail.';
      const error=field.parentElement.querySelector('.error');
      if(error)error.textContent=message;
      if(message){field.setAttribute('aria-invalid','true');valid=false}else field.removeAttribute('aria-invalid');
    });
    const email=form.querySelector('[name="email"]');
    if(email&&email.value&&!/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(email.value)){
      const error=email.parentElement.querySelector('.error');if(error)error.textContent='Enter a valid email address.';
      email.setAttribute('aria-invalid','true');valid=false;
    }
    return valid;
  }
  function gmailCompose(values){
    const subject=`Kriyash Jewels enquiry — ${values.category||'Custom design'}`;
    const body=`Name: ${values.name||''}\nPhone: ${values.phone||''}\nEmail: ${values.email||'Not provided'}\nCategory: ${values.category||''}\n\n${values.message||''}`;
    return `https://mail.google.com/mail/?view=cm&fs=1&to=${encodeURIComponent(destination)}&su=${encodeURIComponent(subject)}&body=${encodeURIComponent(body)}`;
  }
  window.bindKriyashEnquiryForm=function(form){
    if(form.dataset.emailBound)return;
    form.dataset.emailBound='true';
    form.addEventListener('input',event=>{if(event.target.matches('input,textarea,select')&&event.target.hasAttribute('aria-invalid'))clearError(event.target)});
    form.addEventListener('submit',event=>{
      event.preventDefault();
      if(!validate(form)){form.querySelector('[aria-invalid="true"]')?.focus();return}
      const values=Object.fromEntries(new FormData(form).entries());
      const submit=form.querySelector('.form-submit');
      const original=submit?.innerHTML;
      if(submit){submit.disabled=true;submit.textContent='SAVING ENQUIRY…'}
      fetch('api/enquiry.php',{method:'POST',headers:{'Content-Type':'application/json'},body:JSON.stringify({...values,csrf:window.KriyashSite?.csrf||''})})
        .then(async response=>{const data=await response.json();if(!response.ok)throw new Error(data.error||'Could not save your enquiry. Please try again.');return data;})
        .then(()=>window.location.assign(gmailCompose(values)))
        .catch(error=>{const status=form.querySelector('.form-success');if(status)status.textContent=`${error.message} You can contact us directly at ${destination}.`;if(submit){submit.disabled=false;submit.innerHTML=original||'OPEN GMAIL'}});
    });
  };
})();
