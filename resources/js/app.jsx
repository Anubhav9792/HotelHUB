import React from 'react';
import ReactDOM from 'react-dom/client';
import DateTimePicker from './components/DateTimePicker';
import '../css/custom-datepicker.css';

// if (document.getElementById('react-datetime-picker')) {
//     const root = ReactDOM.createRoot(document.getElementById('react-datetime-picker'));
//     root.render(<DateTimePicker inputId="datetime_hidden" />);
// }

document.querySelectorAll('.react-datetime-picker').forEach(el => {
    const inputId = el.getAttribute('data-input-id');
    const root = ReactDOM.createRoot(el);
    root.render(<DateTimePicker inputId={inputId} />);
});
