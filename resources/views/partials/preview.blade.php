{{-- resources/views/partials/preview.blade.php --}}
<div class="preview-container">
    @if(isset($excelData1) && count($excelData1) > 0)
        <h4>File 1 Preview ({{ count($excelData1) }} rows)</h4>
        <div class="table-responsive">
            <table class="table table-bordered">
                <thead>
                    <tr>
                        @if(isset($excelData1[0]) && is_array($excelData1[0]))
                            @foreach($excelData1[0] as $key => $value)
                                <th>Column {{ $key + 1 }}</th>
                            @endforeach
                        @endif
                    </tr>
                </thead>
                <tbody>
                    @foreach(array_slice($excelData1, 0, 5) as $row)
                        <tr>
                            @if(is_array($row))
                                @foreach($row as $cell)
                                    <td>{{ $cell }}</td>
                                @endforeach
                            @endif
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    @else
        <p>No data available for File 1</p>
    @endif

    @if(isset($excelData2) && count($excelData2) > 0)
        <h4>File 2 Preview ({{ count($excelData2) }} rows)</h4>
        <div class="table-responsive">
            <table class="table table-bordered">
                <thead>
                    <tr>
                        @if(isset($excelData2[0]) && is_array($excelData2[0]))
                            @foreach($excelData2[0] as $key => $value)
                                <th>Column {{ $key + 1 }}</th>
                            @endforeach
                        @endif
                    </tr>
                </thead>
                <tbody>
                    @foreach(array_slice($excelData2, 0, 5) as $row)
                        <tr>
                            @if(is_array($row))
                                @foreach($row as $cell)
                                    <td>{{ $cell }}</td>
                                @endforeach
                            @endif
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    @else
        <p>No data available for File 2</p>
    @endif
</div>