<html>
    <head>
        <meta http-equiv="Content-Type" content="text/html; charset=utf-8"/>
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <link href="{{ public_path('css/pdf.css') }}" rel="stylesheet" type="text/css" />
    </head>
    <body>
        <table style="width:100%">
            <tr>
              <td colspan="{{ $data['MAX_COLS'] }}"><img alt="" width="640" src="{{safeImage($data['HEADER'])}}"/></td>
            </tr>
            <tr>
              <td colspan="{{ $data['MAX_COLS'] }}" style="text-align: center"><b>Tổng hợp giá vận chuyển đề xuất {{ $data['CODE'] }}</b></td>
            </tr>
            <tr>
              <td colspan="{{ $data['MAX_COLS'] }}"></td>
            </tr>
            <tr>
                <td colspan="{{ $data['MAX_COLS'] }}" style="text-align: center"><b>Thông tin chung</b></td>
            </tr>
            <tr>
                <td colspan="{{ $data['MAX_COLS'] }}">Ghi chú: {{ excelSafe($data['NOTE']) }}</td>
            </tr>
            <tr>
              <td colspan="{{ $data['MAX_COLS'] }}"></td>
            </tr>
            <tr>
              <td colspan="{{ $data['MAX_COLS'] }}" style="text-align: center"><b>Chi tiết</b></td>
            </tr>
            <tr>
              <td colspan="{{ $data['MAX_COLS'] }}"></td>
            </tr>
            <tr>
              <th style="text-align: center; width: 50px" rowspan="2">Tuyến đường</th>
              <th style="text-align: center" rowspan="2">Số km</th>
              @foreach($data['BASE_QUOTATION']['vehicles'] as $vehicle)
                <th style="text-align: center" colspan="{{ count($vehicle['payloads']) * (count($data['QUOTATIONS']) + 1) }}">
                  {{ excelSafe($vehicle['vehicle_category']['name']) }}
                </th>
              @endforeach
            </tr>
            <tr>
                  @foreach($data['BASE_QUOTATION']['vehicles'] as $v)
                      @foreach($v['payloads'] as $p)
                      <th style="text-align: center" colspan="{{ count($data['QUOTATIONS']) + 1 }}">
                          {{ excelSafe($p['vehicle_payload']['name']) }}
                      </th>
                    @endforeach
                  @endforeach
            </tr>
            <tr>
              <th>Nhà cung cấp</th>
              <th style="text-align: center">-</th>
              @foreach($data['BASE_QUOTATION']['payloads'] as $payload)
                @foreach($data['QUOTATIONS'] as $quotation)
                  <th>
                      {{ isset($quotation['supplier']) ? excelSafe($quotation['supplier']['fullname']) : 'Nhà cung cấp' }}
                  </th>
                @endforeach
                <th>Duyệt</th>
              @endforeach
              </tr>
            <tr>
              <th style="width: 50px">Giá cước vượt trội</th>
              <th style="text-align: center">-</th>
              @foreach($data['BASE_QUOTATION']['payloads'] as $index => $payload)
                @foreach($data['QUOTATIONS'] as $quotation)
                  <th>
                      {{ excelSafe($quotation['payloads'][$index]['extra_price']) }}
                  </th>
                @endforeach
                <th>
                  @if($data['STATUS'] == 2 || $data['STATUS'] == 3)
                    -
                  @endIf
                  @if($data['STATUS'] == 1 || $data['STATUS'] == 4 || $data['STATUS'] == 5)
                      {{ excelSafe($data['QUOTATIONS'][0]['payloads'][$index]['approve_extra_price']) }}
                  @endIf
                </th>
              @endforeach
            </tr>
              @foreach($data['ROADS'] as $ir => $road)
                <tr>
                  <td>{{ excelSafe($road['road']['name']) }}</td>
                  <td style="text-align: center">{{ excelSafe($road['km']) }}</td>
                  @foreach($data['BASE_QUOTATION']['payloads'] as $ip => $payload)
                    @foreach($data['QUOTATIONS'] as $quotation)
                      <td>
                        {{ excelSafe($quotation['payloads'][$ip]['roads'][$ir]['cost']) }}
                      </td>
                    @endforeach
                    <th>
                      @if($data['STATUS'] == 2 || $data['STATUS'] == 3)
                        -
                      @endIf
                      @if($data['STATUS'] == 1 || $data['STATUS'] == 4 || $data['STATUS'] == 5)
                          {{ excelSafe($data['QUOTATIONS'][0]['payloads'][$ip]['roads'][$ir]['approve_cost']) }}
                      @endIf
                    </th>
                  @endforeach
                </tr>
              @endforeach
        </table>
    </body>
</html>
