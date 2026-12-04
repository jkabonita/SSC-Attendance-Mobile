import { useLocalSearchParams } from "expo-router";
import { OfficerForm } from "../../components/OfficerForm";
export default function EditOfficerScreen() {
  const { id } = useLocalSearchParams<{ id: string }>();
  return <OfficerForm id={id} />;
}
