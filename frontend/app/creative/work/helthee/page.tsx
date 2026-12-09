import type { Metadata } from "next";
import HeltheeProjectContent from "@/components/HeltheeProjectContent";
import type { PortfolioCmsData } from "@/components/StrandbioProjectContent";
import { getSeoMetadata } from "@/lib/getSeoMetadata";

export async function generateMetadata(): Promise<Metadata> {
  return getSeoMetadata("creative-work-helthee", {
    title: "Helthee Care Clinic — Brand Identity | Mangroves Global Creative",
    description:
      "Brand identity for Helthee Care Clinic — ECG wordmark, magenta palette, business stationery, medical labelling and pharmaceutical packaging.",
    alternates: { canonical: "/creative/work/helthee" },
  });
}

const jsonLd = {
  "@context": "https://schema.org",
  "@graph": [
    {
      "@type": "BreadcrumbList",
      itemListElement: [
        { "@type": "ListItem", position: 1, name: "Home", item: "https://mangrovesglobal.com" },
        { "@type": "ListItem", position: 2, name: "Creative", item: "https://mangrovesglobal.com/creative" },
        { "@type": "ListItem", position: 3, name: "Selected Work", item: "https://mangrovesglobal.com/creative/work" },
        { "@type": "ListItem", position: 4, name: "Helthee Care Clinic", item: "https://mangrovesglobal.com/creative/work/helthee" },
      ],
    },
    {
      "@type": "CreativeWork",
      name: "Helthee Care Clinic — Brand Identity",
      url: "https://mangrovesglobal.com/creative/work/helthee",
      description: "Brand identity for Helthee Care Clinic — ECG wordmark, magenta palette, business stationery, medical labelling and pharmaceutical packaging.",
      creator: { "@type": "Organization", name: "Mangroves Global Trading FZ LLC", url: "https://mangrovesglobal.com" },
    },
  ],
};

export default async function HeltheeProjectPage() {
  const API_BASE = process.env.NEXT_PUBLIC_API_BASE_URL ?? "https://api.mangrovesglobal.com";
  let cmsData: PortfolioCmsData | undefined;
  try {
    const res = await fetch(`${API_BASE}/api/portfolio-projects/helthee`, { next: { revalidate: 300 } });
    if (res.ok) {
      const json = await res.json();
      if (json?.data) cmsData = json.data;
    }
  } catch { /* fall back to hardcoded content */ }

  return (
    <>
      <script type="application/ld+json" dangerouslySetInnerHTML={{ __html: JSON.stringify(jsonLd) }} />
      <HeltheeProjectContent cmsData={cmsData} />
    </>
  );
}
