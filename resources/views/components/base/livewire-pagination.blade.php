
@if ($paginator->hasPages())

<div class="fs-6 fw-bold text-gray-700">Showing {{ $paginator->firstItem() ? $paginator->firstItem() : 0}} to {{ $paginator->lastItem() ? $paginator->lastItem() : 0 }} of {{ $paginator->total() }} entries</div>

    <nav class="d-flex justify-items-center justify-content-between">
        {{-- <div class="d-flex justify-content-between flex-fill">
            <ul class="pagination">
                <!-- Previous Page Link -->
                @if ($paginator->onFirstPage())
                    <li class="page-item previous disabled" aria-disabled="true">
                        <span class="page-link">@lang('pagination.previous')</span>
                    </li>
                @else
                    <li class="page-item previous">
                        <button wire:click="previousPage('{{$paginator->getOptions()['pageName']}}')" wire:loading.attr="disabled" rel="prev" class="page-link">
                            <i class="previous"></i>
                        </button>
                    </li>
                @endif

                <!-- Next Page Link -->
                @if ($paginator->hasMorePages())
                    <li class="page-item next">
                        <button class="page-link" wire:click="nextPage('{{$paginator->getOptions()['pageName']}}')" wire:loading.attr="disabled" rel="next">
                            <i class="next"></i>
                        </button>
                    </li>
                @else
                    <li class="page-item next disabled" aria-disabled="true">
                        <span class="page-link">@lang('pagination.next')</span>
                    </li>
                @endif
            </ul>
        </div> --}}

        <div class="flex-sm-fill d-sm-flex align-items-sm-center justify-content-sm-between">

            <div>
                <ul class="pagination">
                    {{-- Previous Page Link --}}
                    @if ($paginator->onFirstPage())
                        <li class="page-item previous disabled" aria-disabled="true" aria-label="@lang('pagination.previous')">
                            <span class="page-link" aria-hidden="true">&lsaquo;</span>
                        </li>
                    @else
                        <li class="page-item previous">
                            {{-- <a class="page-link"wire:click="previousPage('{{$paginator->getOptions()['pageName']}}')" wire:loading.attr="disabled" rel="prev" aria-label="@lang('pagination.previous')">&lsaquo;</a> --}}
                            <button wire:click="previousPage('{{$paginator->getOptions()['pageName']}}')" wire:loading.attr="disabled" rel="prev" class="page-link">
                                <i class="previous"></i>
                            </button>
                        </li>
                    @endif

                    {{-- Pagination Elements --}}
                    @foreach ($elements as $element)

                        {{-- "Three Dots" Separator --}}
                        @if (is_string($element))
                            <li class="page-item disabled" aria-disabled="true"><span class="page-link">{{ $element }}</span></li>
                        @endif

                        {{-- Array Of Links --}}
                        @if (is_array($element))
                            @foreach ($element as $page => $url)

                                @if ($page == $paginator->currentPage())
                                    <li class="page-item active" aria-current="page"><span class="page-link">{{ $page }}</span></li>
                                @else
                                    <li class="page-item">
                                        <a href="javascript:;" class="page-link" wire:click="gotoPage({{$page}} , '{{$paginator->getOptions()['pageName']}}')" wire:loading.attr="disabled">{{ $page }}</a>
                                    </li>
                                @endif
                            @endforeach
                        @endif
                    @endforeach

                    {{-- Next Page Link --}}
                    @if ($paginator->hasMorePages())
                        <li class="page-item next">
                            {{-- <a class="page-link" wire:click="nextPage('{{$paginator->getOptions()['pageName']}}')" wire:loading.attr="disabled" rel="next" aria-label="@lang('pagination.next')">&rsaquo;</a> --}}
                            <button class="page-link" wire:click="nextPage('{{$paginator->getOptions()['pageName']}}')" wire:loading.attr="disabled" rel="next">
                                <i class="next"></i>
                            </button>
                        </li>
                    @else
                        <li class="page-item next disabled" aria-disabled="true" aria-label="@lang('pagination.next')">
                            <span class="page-link" aria-hidden="true">&rsaquo;</span>
                        </li>
                    @endif
                </ul>
            </div>
        </div>
    </nav>
@endif


