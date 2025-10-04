/* ===== Generic helpers ===== */
function closeAllDropdowns(except = null){
  document.querySelectorAll('#genderDropdown, #bloodGroupDropdown, #stateDropdown, .salary-dropdown')
    .forEach(el => { if (el !== except) el.classList.add('hidden'); });
}

/* ===== Gender ===== */
function toggleGenderDropdown(){
  const dd = document.getElementById('genderDropdown');
  closeAllDropdowns(dd);
  dd.classList.toggle('hidden');
}
function selectGender(value){
  document.getElementById('genderInput').value = value;
  document.getElementById('gender').value = value;
  closeAllDropdowns();
}

/* ===== Blood Group ===== */
function toggleBloodGroupDropdown(){
  const dd = document.getElementById('bloodGroupDropdown');
  closeAllDropdowns(dd);
  dd.classList.toggle('hidden');
}
function selectBloodGroup(value){
  document.getElementById('bloodGroupInput').value = value;
  document.getElementById('bloodGroup').value = value;
  closeAllDropdowns();
}

/* ===== State (no search; click to pick) ===== */
function toggleStateDropdown(){
  const dd = document.getElementById('stateDropdown');
  closeAllDropdowns(dd);
  dd.classList.toggle('hidden');
}
function selectState(li){
  document.getElementById('stateSearch').value = li.textContent.trim();
  closeAllDropdowns();
}

/* ===== Salary (reusable for Father/Mother) ===== */
function toggleSalaryDropdown(btn){
  const picker = btn.closest('.salary-picker');
  const dd = picker.querySelector('.salary-dropdown');
  closeAllDropdowns(dd);
  // reset search
  const search = dd.querySelector('.salary-search');
  if (search){ search.value = ''; filterSalaryOptions(search); }
  dd.classList.toggle('hidden');
}
function filterSalaryOptions(inputEl){
  const q = inputEl.value.toLowerCase();
  const lis = inputEl.closest('.salary-dropdown').querySelectorAll('.salary-options li');
  lis.forEach(li => li.style.display = li.textContent.toLowerCase().includes(q) ? '' : 'none');
}
function selectSalaryOption(liEl, value){
  const picker = liEl.closest('.salary-picker');
  const trigger = picker.querySelector('button');
  trigger.textContent = value;
  const hidden = picker.querySelector('input[type="hidden"]');
  if (hidden) hidden.value = value;
  closeAllDropdowns();
}

/* Close when clicking outside */
document.addEventListener('click', (e) => {
  if (!e.target.closest('.relative') && !e.target.closest('.salary-picker')) {
    closeAllDropdowns();
  }
});
