(() => {
  const settings = window.KriyashSite || {};
  if (settings.background) {
    document.documentElement.style.setProperty('--ink', settings.background);
    document.documentElement.style.setProperty('--navy', settings.background);
    document.documentElement.style.setProperty('--navy2', settings.background);
  }
  const phoneDigits = (settings.phoneDigits || '').replace(/\D/g, '');
  document.querySelectorAll('a[href^="tel:"]').forEach(link => {
    if (phoneDigits) link.href = `tel:+${phoneDigits}`;
    if (link.classList.contains('call-fab')) link.setAttribute('aria-label', `Call Kriyash Jewels at ${settings.phone || ''}`);
    else if (link.textContent.trim()) link.textContent = settings.phone || link.textContent;
  });
  document.querySelectorAll('a[href*="mail.google.com"]').forEach(link => {
    link.href = `https://mail.google.com/mail/?view=cm&fs=1&to=${encodeURIComponent(settings.email || '')}`;
    if (link.textContent.includes('@')) link.textContent = link.textContent.startsWith('Enquiries: ')
      ? `Enquiries: ${settings.email}` : settings.email;
  });
  document.querySelectorAll('a[href*="wa.me/"]').forEach(link => {
    if (!settings.whatsappEnabled || !settings.whatsappDigits) { link.hidden = true; return; }
    const current = new URL(link.href);
    link.href = `https://wa.me/${settings.whatsappDigits}${current.search}`;
  });
  const footerColumns = [...document.querySelectorAll('.footer-col')];
  const contact = footerColumns.find(column => column.querySelector(':scope > span')?.textContent.trim() === 'GET IN TOUCH');
  if (contact) {
    const phone = contact.querySelector('a[href^="tel:"]');
    if (phone) phone.textContent = settings.phone || phone.textContent;
    const contactEmail = contact.querySelectorAll('a')[1];
    if (contactEmail && settings.email) contactEmail.textContent = `Enquiries: ${settings.email}`;
    const address = contact.querySelector('p');
    if (address && settings.address) address.textContent = settings.address;
  }
  for (const [label, url] of Object.entries({Instagram:settings.instagram, Facebook:settings.facebook, YouTube:settings.youtube, Pinterest:settings.pinterest})) {
    const link = document.querySelector(`.social-icon-link[aria-label="${label}"]`);
    if (link && url) link.href = url;
    if (link && !url) link.remove();
  }
  const socialRow=document.querySelector('.social-icon-row');
  if(socialRow){
    for(const [label,url,mark] of [['YouTube',settings.youtube,'▶'],['Pinterest',settings.pinterest,'P']]){
      if(url&&!socialRow.querySelector(`[aria-label="${label}"]`)){
        const link=document.createElement('a');link.className='social-icon-link';link.href=url;link.target='_blank';link.rel='noopener';link.setAttribute('aria-label',label);link.title=label;link.textContent=mark;socialRow.append(link);
      }
    }
  }
})();
