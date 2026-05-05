document.querySelector('.filter-btn').addEventListener('click', function() {
  const filterData = {};

  // Дата
  const dateFrom = document.getElementById('date-from')?.value;
  const dateTo = document.getElementById('date-to')?.value;
  if (dateFrom || dateTo) {
    filterData.DATE = { from: dateFrom, to: dateTo };
  }

  // Курс
  const rateFrom = document.getElementById('rate-from')?.value;
  const rateTo = document.getElementById('rate-to')?.value;
  if (rateFrom || rateTo) {
    filterData.COURSE = { from: rateFrom, to: rateTo };
  }

  // Коды валют (чекбоксы)
  const checkedCodes = [];
  document.querySelectorAll('.checkbox-group input[type="checkbox"]:checked').forEach(cb => {
    checkedCodes.push(cb.value);
  });
  if (checkedCodes.length) {
    filterData.CODE = checkedCodes;
  }
  
  if (Object.keys(filterData).length){
	  
	const tableData = document.getElementById('tableData');  
	
	request = BX.ajax.runComponentAction('demo.rates:rates.list', 'ajaxRequest', {
	  mode: 'class',
	  signedParameters: tableData.getAttribute('data-ar-params'),
	  data: {
		'filterData' : filterData,
		'addiSigned' : tableData.getAttribute('data-addi-signed')
	  }
	})

	request.then(function(response){
		
		if(response.status === 'success'){
			
			if(response.data){
				
				tableData.innerHTML = response.data;				
			}
		}
	})
  }  
});