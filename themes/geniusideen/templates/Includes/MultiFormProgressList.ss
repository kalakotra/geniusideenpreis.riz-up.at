$CurrentStep.Content
<div class="bg-light mb-3 rounded-lg overflow-hidden">
    <div class="row m-0">
        <% loop $StepGroups %>
            <div class="col-3 px-0 py-2 text-center step-group step-group--$LinkingMode<% if $LinkingMode == 'current' %> bg-primary text-white<% end_if %>"<% if $LinkingMode == 'current' %> aria-current="step"<% end_if %>>
                $Title
            </div>
        <% end_loop %>
    </div>
</div>
