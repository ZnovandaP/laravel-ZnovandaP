import $ from "jquery";

export const deleteHospital = (id) => {
  $.ajax({
    url: '/hospitals/' + id,
    type: 'DELETE',
    success: function (result) {
      location.reload();
    },

    error: function (xhr) {
      console.log(xhr.responseText);
    }
  });
}

export const searchHospital = (name) => {
  $.ajax({
    url: '/hospitals/input/search',
    type: 'GET',
    data: {
      name: name
    },
    success: function (result) {
      let template = '';

      if (!result.length) {
        template += `<div class="dropdown-item">No Result</div>`  
      }
      
      result.forEach((item) => {
        template += `<div class="dropdown-item" data-id="${item.id}">${item.name}</div>`
      })
      $('#searchable-dropdown-list').html(template)
    },

    error: function (xhr) {
      console.log(xhr.responseText);
    }
  });
}