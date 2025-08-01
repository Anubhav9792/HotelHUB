function showAlert (msg, type='success') {
    $("#alBox").al({

        // default, success, warning, error
        context: type,

        text: {
          // The title bar of your alert
          title: type.toUpperCase(),
          // The more verbose description of the alert.
          description: msg,
          // The text of the "dismiss" button
          dismiss: "close"
        },

        classes: {
          // Classes to be added to #alBox
          container: "",
          // Classes to be added to #alBox-panel
          panel: "",
          // Classes to be added to #alBox-title
          title: "",
          // Classes to be added to #alBox-description
          description: "",
          // Classes to be added to the hr element above the dismiss button
          hr: "",
          // Classes to be added to the dismiss button
          dismiss: ""
        },

        // The number of seconds your alert will appear.
        // Can also define as "infinite" to stay on screen until dismissal.
        seconds: "infinite",
        // URL Location to redirect after the alert is done
        redirect: ""

        });
}
