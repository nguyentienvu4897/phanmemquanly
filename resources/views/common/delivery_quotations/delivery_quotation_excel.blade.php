<html>
    <head>
        <meta http-equiv="Content-Type" content="text/html; charset=utf-8"/>
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <link href="{{ public_path('css/pdf.css') }}" rel="stylesheet" type="text/css" />
    </head>
    <body>
        <table style="width:100%">
            <tr>
              <td colspan="{{ $data['MAX_COLS'] }}" style="text-align: center"><b>Mẫu báo giá vận chuyển {{ $data['CODE'] }}</b></td>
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
              @foreach($data['VEHICLES'] as $vehicle)
                <th style="text-align: center" colspan="{{ count($vehicle['payloads']) }}">
                  {{ excelSafe($vehicle['vehicle_category']['name']) }}
                </th>
              @endforeach
            </tr>
            <tr>
              @foreach($data['VEHICLES'] as $vehicle)
                @foreach($vehicle['payloads'] as $payload)
                  <th style="text-align: center">
                    {{ excelSafe($payload['vehicle_payload']['name']) }}
                  </th>
                @endforeach
              @endforeach
            </tr>
            <tr>
              <th style="text-align: center; width: 50px">Giá cước vượt trội</th>
              <th style="text-align: center">-</th>
              @foreach($data['VEHICLES'] as $vehicle)
                @foreach($vehicle['payloads'] as $payload)
                  <th>
                  </th>
                @endforeach
              @endforeach
            </tr>
              @foreach($data['ROADS'] as $road)
                <tr>
                  <td>{{ excelSafe($road['road']['name']) }}</td>
                  <td style="text-align: center">{{ excelSafe($road['km']) }}</td>
                  @foreach($data['VEHICLES'] as $vehicle1)
                    @foreach($vehicle1['payloads'] as $payload1)
                      <td>
                      </td>
                    @endforeach
                  @endforeach
                </tr>
              @endforeach
        </table>
    </body>
</html>
