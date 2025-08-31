export const deletePatient = (id) => {
  $.ajax({
    url: '/patients/' + id,
    type: 'DELETE',
    success: function (result) {
      location.reload();
    },

    error: function (xhr) {
      console.log(xhr.responseText);
    }
  });
}