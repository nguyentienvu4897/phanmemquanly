<div class="modal fade" id="modalCalculateDeliveryCost" tabindex="-1" role="dialog" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h4 class="semi-bold">Dự tính chi phí vận chuyển</h4>
            </div>
            <div class="modal-body">
                <div class="form-group">
                    <label class="form-label">Chọn tuyến đường</label>
                    <select class="form-control select2-in-modal" ng-model="shippingCost.road_id" ng-change="handleSelectRoad()">
                        <option value="" ng-selected="true">Chọn 1 tuyến đường</option>
                        <option ng-value="r.id" ng-repeat="r in shippingCost.roads"><% r.name %></option>
                    </select>
                </div>
                <div class="form-group">
                    <label class="form-label">Chọn loại xe</label>
                    <select class="form-control select2-in-modal" ng-model="shippingCost.vehicle_category_id" ng-change="handleSelectVehicle()">
                        <option value="" ng-selected="true">Chọn 1 loại xe</option>
                        <option ng-value="v.id" ng-repeat="v in shippingCost.vehicleCategories"><% v.name %></option>
                    </select>
                </div>
                <div class="form-group">
                    <label class="form-label">Chọn trọng tải xe</label>
                    <select class="form-control select2-in-modal" ng-model="shippingCost.vehicle_payload_id" ng-change="handleSelectPayload()">
                        <option value="" ng-selected="true">Chọn 1 trọng tải xe</option>
                        <option ng-value="v.id" ng-repeat="v in shippingCost.vehiclePayloads"><% v.name %></option>
                    </select>
                </div>
                <table class="table table-bordered no-more-tables table-head-border" ng-if="shippingCost.selectedRoad.km">
                    <thead>
                    <tr>
                        <th>Trọng tải</th>
                        <th>Số km</th>
                        <th>Giá vốn</th>
                        <th>Giá bán</th>
                    </tr>
                    </thead>
                    <tbody>
                    <tr>
                        <td class="text-center"><% shippingCost.selectedRoad.p_name %></td>
                        <td class="text-center"><% shippingCost.selectedRoad.km | my_number %></td>
                        <td class="text-center"><% shippingCost.selectedRoad.cost | number:0 %></td>
                        <td class="text-center"><% shippingCost.selectedRoad.cost * coefficient_price_delivery | number:0 %></td>
                    </tr>
                    </tbody>
                </table>
                <p ng-if="!shippingCost.selectedRoad.km">Không tìm thấy dữ liệu phù hợp</p>
            </div>
            <div class="modal-footer">
                <button type="submit" class="btn btn-success" ng-click="useDeliveryCostTmp()">
                    Sử dụng giá vận chuyển
                </button>
                <button type="button" class="btn btn-danger" data-dismiss="modal" ><i class="fa fa-remove"></i>   Hủy</button>
            </div>
        </div>
        <!-- /.modal-content -->
    </div>
    <!-- /.modal-dialog -->
</div>
