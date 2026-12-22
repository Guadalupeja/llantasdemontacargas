{{-- RGX_HUBSPOT_LEAD_V1: solo confirmaciones de HubSpot, sin datos personales. --}}
<script>
(function (w) {
  'use strict';
  if (w.RgxHubspotLead) return;

  var allowedFormId = '26f426a7-e620-42df-98a3-43e10a899b6c';
  var sequence = 0;

  w.RgxHubspotLead = {
    createCallback: function (formId) {
      var reported = false;
      return function () {
        if (reported || String(formId).toLowerCase() !== allowedFormId) return;
        // Una confirmación por instancia renderizada. No inspeccionar $form ni submissionValues.
        reported = true;
        try {
          w.dataLayer = w.dataLayer || [];
          w.dataLayer.push({
            event: 'rgx_hubspot_lead_success',
            form_id: allowedFormId,
            portal_id: '7547674',
            lead_source: 'hubspot_form',
            event_id: 'rgx-hs-' + Date.now().toString(36) + '-' + (++sequence) + '-' + Math.random().toString(36).slice(2, 10)
          });
        } catch (error) {
          // La medición no debe interrumpir la confirmación ni la redirección del formulario.
          reported = false;
        }
      };
    }
  };
})(window);
</script>
