import {
  HashRouter as Router,
  Routes,
  Route,
  Navigate,
} from "react-router-dom";

import { __ } from "@wordpress/i18n";

import Demos from "../../../../bpl-tools/Admin/Demos";
// The Base components take the plan data as a prop: the bundled copy (utils/product-23056.json) is used,
// so these pages make no request to api.bplugins.com. Update the file when the plans or prices change.
import PricingBase from "../../../../bpl-tools/Admin/Pricing/Base";
import FeatureCompareBase from "../../../../bpl-tools/Admin/FeatureCompare/Base";
import Settings from "../../../../bpl-tools/Admin/Settings";

import Layout from "./Layout";
import Welcome from "./Welcome";
import GoogleFontsSetting from "./GoogleFontsSetting";
import { demoInfo, pricingInfo, welcomeInfo } from "../utils/data";
import product from "../utils/product-23056.json";

// Exactly what uninstall.php deletes.
const cleanupItems = [
  __("ShortCode posts (Recent Products > ShortCodes)", "recent-products-block"),
  __("Plugin settings (Google Fonts and this option)", "recent-products-block"),
];

const App = (props) => {
  const { adminUrl } = props;

  return (
    <Router>
      <Routes>
        <Route path="/" element={<Layout {...props} />}>
          <Route index element={<Welcome {...props} {...welcomeInfo(adminUrl)} />} />

          <Route path="welcome" element={<Welcome {...props} {...welcomeInfo(adminUrl)} />} />

          <Route
            path="demos"
            element={<Demos demoInfo={demoInfo} {...props} />}
          />

          <Route
            path="pricing"
            element={
              <PricingBase pricingInfo={pricingInfo} options={{}} {...props} product={product} />
            }
          />

          <Route
            path="feature-comparison"
            element={<FeatureCompareBase plans={["free", "pro"]} {...props} product={product} />}
          />

          <Route path="settings" element={<Settings {...props} ajaxAction="wrpbSaveUninstallOption" cleanupItems={cleanupItems}><GoogleFontsSetting {...props} /></Settings>} />

          <Route path="*" element={<Navigate to="/welcome" replace />} />
        </Route>
      </Routes>
    </Router>
  );
};
export default App;
