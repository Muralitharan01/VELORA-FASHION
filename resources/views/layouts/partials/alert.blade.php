<!-- AngularJS Toasts (Dynamic Alert Component) -->
<div class="toast-container position-fixed bottom-0 end-0 p-3" style="z-index: 2000;">
    <div id="veloraToast" class="toast align-items-center text-white border-0" role="alert" aria-live="assertive" aria-atomic="true">
        <div class="d-flex">
            <div class="toast-body">
                <i class="bi me-2" ng-class="{'bi-check-circle-fill': toastType === 'success', 'bi-exclamation-triangle-fill': toastType === 'danger' || toastType === 'error', 'bi-info-circle-fill': toastType === 'info'}"></i>
                <span ng-bind="toastMessage"></span>
            </div>
            <button type="button" class="btn-close btn-close-white me-2 m-auto" data-bs-dismiss="toast" aria-label="Close"></button>
        </div>
    </div>
</div>

<!-- Laravel Flash Messages -->
@if(session('success'))
<script>
    window.addEventListener('DOMContentLoaded', (event) => {
        const scope = angular.element(document.body).scope();
        if (scope) {
            scope.$apply(() => {
                scope.showAlert("{{ session('success') }}", 'success');
            });
        }
    });
</script>
@endif

@if(session('error') || session('danger'))
<script>
    window.addEventListener('DOMContentLoaded', (event) => {
        const scope = angular.element(document.body).scope();
        if (scope) {
            scope.$apply(() => {
                scope.showAlert("{{ session('error') ?: session('danger') }}", 'danger');
            });
        }
    });
</script>
@endif
