import $ from "jquery";
import { deleteHospital, searchHospital } from "../api/hospitals";

searchHospital('');

$('#hospital-btn-delete').on('click', function (e) {
  e.preventDefault();
  const id = $('#hospital-btn-delete').data('id');
  deleteHospital(id);
});

$('#searchable-dropdown-search').on('input', function (e) {
  console.log(e.target.value);

  setTimeout(() => {
    searchHospital(e.target.value);
  }, 500);
  
})

$('#searchable-dropdown-list').on('click', '.dropdown-item', function (e) {
  e.preventDefault();
  const id = $(this).data('id');
  const name = $(this).text();
  const buttonTrigger =  $('#searchable-dropdown-trigger') 
  const input =  $('#searchable-dropdown-input') 

  input.val(id);
  buttonTrigger.text(name).addClass('fw-bold').addClass('btn-outline-primary').removeClass('btn-outline-secondary');
})

