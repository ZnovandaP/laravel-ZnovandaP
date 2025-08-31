import $ from "jquery";
import { deletePatient } from "../api/patients";

$('#patients-btn-delete').on('click', function (e) {
  e.preventDefault();
  const id = $('#patients-btn-delete').data('id');
  deletePatient(id);
});