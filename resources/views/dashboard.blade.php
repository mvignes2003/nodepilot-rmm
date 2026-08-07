<x-app-layout>
    <x-slot name="header">
        Dashboard
    </x-slot>

    <div class="row">
        <div class="col-12">
            @can('machine_viewAny')
                <div class="d-flex align-items-center mb-4">
                    <div class="bg-white px-3 py-2 rounded-pill shadow-sm d-inline-flex align-items-center" style="font-size: 0.85rem; font-weight: 600; color: #475569;">
                        <i class="bi bi-house-door-fill text-primary me-2"></i>
                        <i class="bi bi-chevron-right text-secondary mx-2" style="font-size: 10px;"></i>
                        Dashboard
                    </div>
                </div>
                
                <div class="white-card mb-4">
                    <div class="d-flex align-items-center justify-content-between mb-4">
                        <h5 class="mb-0 fw-bold d-flex align-items-center text-dark">
                            <i class="bi bi-grid-1x2 me-2"></i> Welcome Back
                        </h5>
                        <button class="btn btn-outline-secondary btn-sm d-flex align-items-center rounded-2 px-3 fw-semibold">
                            <i class="bi bi-plus me-1"></i> Quick Action
                        </button>
                    </div>
                    
                    <div class="text-secondary" style="font-size: 0.95rem;">
                        You're logged in to NodePilot! Your system is running smoothly.
                    </div>
                </div>
            @endcan
            
            <div class="d-flex justify-content-center mt-4">
                <div class="white-card text-center shadow" style="max-width: 600px; width: 100%;">
                    <i class="bi bi-cloud-arrow-down text-primary mb-3" style="font-size: 4rem;"></i>
                    <h3 class="fw-bold mb-3">Install NodePilot Agent</h3>
                    <p class="text-secondary mb-4">
                        Welcome! To connect your machine to the NodePilot network, you need to download and install the agent. Click the button below to download the setup package, then run it on your machine.
                    </p>
                    <a href="{{ route('agent.download') }}" class="btn btn-primary btn-lg rounded-pill px-5 shadow-sm fw-bold">
                        <i class="bi bi-download me-2"></i> Download Agent
                    </a>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
