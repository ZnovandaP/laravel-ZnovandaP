import axios from 'axios';
import * as bootstrap from 'bootstrap'
import '../scss/styles.scss';
import $ from 'jquery';
import './src/handler/hospitals-handler'
import './src/handler/patients-handler'
window.$ = $;
window.jQuery = $;

const csrfToken = $('meta[name="csrf-token"]').attr('content');
  $.ajaxSetup({
    headers: {
      'X-CSRF-TOKEN': csrfToken
    }
  })

  console.log(csrfToken);
  
window.axios = axios;

window.axios.defaults.headers.common['X-Requested-With'] = 'XMLHttpRequest';
